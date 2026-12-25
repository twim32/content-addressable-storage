<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Storage\StorageFile;

/**
 * Checks local storage traversal and file metadata.
 */
final class StorageTest extends FilesystemTestCase
{
    /**
     * Verify that directories are excluded from listings and nested files are purged.
     */
    public function testListsOnlyFilesAndPurgesNestedContent(): void
    {
        mkdir($this->directory . '/nested');
        $path = $this->directory . '/nested/' . md5('hello');
        file_put_contents($path, 'hello');

        $files = $this->storage->listFiles();
        self::assertCount(1, $files);
        self::assertSame($path, $files[0]->getPathname());
        $this->storage->purge();
        self::assertFileDoesNotExist($path);
    }

    /**
     * Check the basename, path extension and stored checksum of a file record.
     */
    public function testStorageFileMetadata(): void
    {
        $file = new StorageFile('/nested/a.txt', 'a.txt', md5('a'), 'text/plain', 1, null, 'txt');
        self::assertSame('a.txt', $file->getFilename());
        self::assertSame('txt', $file->getExtension());
        self::assertSame(md5('a'), $file->getHash());
    }
}
