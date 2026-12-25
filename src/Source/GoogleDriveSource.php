<?php

namespace Eartal\ContentAddressableStorage\Source;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Google\Client;
use Google\Exception;
use Google\Service\Drive;
use Psr\Http\Message\StreamInterface;

/**
 * Reads Drive metadata and downloads file contents through the Google API client.
 */
class GoogleDriveSource implements SourceInterface
{
    /**
     * Use an existing Drive service for listing and media requests.
     */
    public function __construct(private Drive $drive)
    {

    }

    /**
     * Build a read-only Drive client from a credentials file.
     *
     * @param string $credentials Path to the Google credentials JSON file.
     * @throws Exception If the client rejects the authentication configuration.
     */
    public static function fromCredentials(string $credentials): self
    {
        $client = new Client();
        $client->setAuthConfig($credentials);
        $client->addScope(Drive::DRIVE_READONLY);
        $drive = new Drive($client);
        return new self($drive);
    }

    /**
     * Collect all pages of accessible, non-trashed files, excluding folders. Some entries lack MD5 checksums.
     *
     * @return list<SourceFile>
     * @throws \Google\Service\Exception If a listing request fails.
     */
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

    /**
     * Request the original media by Drive ID. The caller must close the response stream.
     *
     * @throws \Google\Service\Exception If Drive rejects the download.
     */
    public function open(SourceFile $file): StreamInterface
    {
        $response = $this->drive->files->get($file->sourceId, [
            'alt' => 'media',
        ]);
        return $response->getBody();
    }
}