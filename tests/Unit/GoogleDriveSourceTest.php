<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Source\GoogleDriveSource;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\FileList;
use Google\Service\Drive\Resource\Files;
use PHPUnit\Framework\TestCase;

/**
 * Checks Drive listing behavior using simulated API pages.
 */
final class GoogleDriveSourceTest extends TestCase
{
    /**
     * Verify that the next page token is forwarded and metadata survives conversion.
     */
    public function testListsAllPagesAndMapsMetadata(): void
    {
        $drive = $this->createStub(Drive::class);
        $drive->files = $this->createMock(Files::class);
        $drive->files->expects(self::exactly(2))->method('listFiles')
            ->willReturnCallback(static function (array $options): FileList {
                $first = $options['pageToken'] === null;
                if (!$first) {
                    self::assertSame('next', $options['pageToken']);
                }
                $page = new FileList();
                $page->setNextPageToken($first ? 'next' : null);
                $page->setFiles([new DriveFile([
                    'id' => $first ? 'a' : 'b',
                    'name' => 'example.txt',
                    'md5Checksum' => md5('hello'),
                    'size' => '5',
                ])]);
                return $page;
            });

        $files = (new GoogleDriveSource($drive))->list();

        self::assertSame(['a', 'b'], array_column($files, 'sourceId'));
        self::assertSame('example.txt', $files[0]->filename);
        self::assertSame(md5('hello'), $files[0]->hash);
        self::assertSame(5, $files[0]->size);
    }
}
