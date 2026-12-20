<?php

namespace Eartal\ContentAddressableStorage\Source;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Google\Client;
use Google\Exception;
use Google\Service\Drive;
use Psr\Http\Message\StreamInterface;

class GoogleDriveSource implements SourceInterface
{
    public function __construct(private Drive $drive)
    {

    }

    /**
     * @throws Exception
     */
    public static function fromCredentials(string $credentials): self
    {
        $client = new Client();
        $client->setAuthConfig($credentials);
        $client->addScope(Drive::DRIVE_READONLY);
        $drive = new Drive($client);
        return new self($drive);
    }

    public function list(): array
    {
        $files = [];
        $pageToken = null;

        do {
            $response = $this->drive->files->listFiles([
                'q' => "mimeType != 'application/vnd.google-apps.folder' and trashed = false",
                'fields' => 'nextPageToken, files(id,name,mimeType,md5Checksum,size)',
                'pageSize' => 10,
                'pageToken' => $pageToken,
            ]);

            foreach ($response->getFiles() as $file) {
                $files[] = new SourceFile(
                    'google-drive',
                    $file->getId(),
                    null,
                    $file->getName(),
                    $file->getMd5Checksum(),
                    $file->getMimeType(),
                    $file->getSize(),
                    $file->getCreatedTime(),
                    $file->getFileExtension(),
                );
            }

            $pageToken = $response->getNextPageToken();

        } while ($pageToken !== null);

        return $files;
    }

    public function open(SourceFile $file): StreamInterface
    {
        $response = $this->drive->files->get($file->sourceId, [
            'alt' => 'media',
        ]);
        return $response->getBody();
    }
}