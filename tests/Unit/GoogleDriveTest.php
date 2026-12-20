<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Storage\Storage;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Exception;
use PHPUnit\Framework\TestCase;

class GoogleDriveTest extends TestCase
{
    /**
     * @throws Exception
     * @throws \Google\Exception
     */
    public function testGoogleDriveConnection()
    {
        $client = new Client();
        $client->setAuthConfig(__DIR__ . '/gd-service-account.json');
        $client->addScope(Drive::DRIVE_READONLY);
        $client->setAccessType('offline');

        $drive = new Drive($client);

        $files = $drive->files->listFiles([
            'q' => "mimeType != 'application/vnd.google-apps.folder' and trashed = false",
            'fields' => 'nextPageToken, files(id,name,mimeType,md5Checksum,size)',
            'pageSize' => 1000,
        ]);

        $gd = [];
        foreach ($files->getFiles() as $file) {
            $gd[] = new SourceFile(
                $file->getId(),
                $file->getName(),
                $file->getMd5Checksum()
            );
        }

        // WORKS
///*        foreach($gd as $file) {
//            $response = $drive->files->get($file->sourceId, [
//                'alt' => 'media',
//            ]);
//
//            file_put_contents(
//                __DIR__ . '/tmp/' . $file->path,
//                $response->getBody()
//            );
//        }*/


        foreach ($files as $file) {
            $start = hrtime(true);

            $response = $drive->files->get($file->getId(), [
                'alt' => 'media',
            ]);

            var_dump($response->getBody()); die;

            printf(
                "%s: %.2f ms (%d bytes)\n",
                $file->getName(),
                (hrtime(true) - $start) / 1e6,
                $file->getSize()
            );
        }
    }
}
