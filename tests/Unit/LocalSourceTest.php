<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Source\LocalSource;

/**
 * Exercises local metadata discovery and streaming with real files.
 */
final class LocalSourceTest extends FilesystemTestCase
{
    /**
     * Verify nested file metadata and read the original bytes through the source.
     */
    public function testListsAndOpensNestedFiles(): void
    {
        mkdir($this->directory . '/nested');
        file_put_contents($this->directory . '/nested/example.txt', 'hello');
        $source = new LocalSource($this->directory);
        $files = $source->list();

        self::assertCount(1, $files);
        self::assertSame('example.txt', $files[0]->getFilename());
        self::assertSame(md5('hello'), $files[0]->hash);
        self::assertSame(5, $files[0]->size);
        $stream = $source->open($files[0]);
        try {
            self::assertSame('hello', $stream->getContents());
        } finally {
            $stream->close();
        }
    }
}
