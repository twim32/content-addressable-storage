<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Source\SourceFile;
use Eartal\ContentAddressableStorage\Sync\Executor;
use Eartal\ContentAddressableStorage\Sync\OperationDownload;
use Eartal\ContentAddressableStorage\Sync\Planner;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\StreamInterface;
use RuntimeException;

/**
 * Covers storage integrity, resource cleanup and deletion behavior.
 */
final class StorageRegressionTest extends FilesystemTestCase
{
    /**
     * Verify that binary data survives writes spanning multiple chunks.
     */
    public function testWritePreservesBinaryContentAcrossChunks(): void
    {
        $content = str_repeat("a\0b", 4000);
        $hash = md5($content);
        $this->storage->write($hash, Utils::streamFor($content));

        self::assertSame($content, file_get_contents($this->directory . '/' . $hash));
    }

    /**
     * Simulate a read failure after a partial write and check for leftover files.
     */
    public function testInterruptedWriteLeavesNoPartialFile(): void
    {
        $hash = md5('complete');
        $stream = $this->createStub(StreamInterface::class);
        $stream->method('eof')->willReturn(false);
        $reads = 0;
        $stream->method('read')->willReturnCallback(static function () use (&$reads): string {
            return $reads++ === 0 ? 'comp' : throw new RuntimeException('Interrupted');
        });

        try {
            $this->storage->write($hash, $stream);
            self::fail('Expected the read error to propagate');
        } catch (RuntimeException $error) {
            self::assertSame('Interrupted', $error->getMessage());
        }

        self::assertSame([], $this->storage->listFiles());
    }

    /**
     * Check that a failed transfer still closes the source stream exactly once.
     */
    public function testExecutorClosesStreamWhenWriteFails(): void
    {
        $file = new SourceFile('test', null, null, 'a', md5('a'), null, 1, null, null);
        $stream = $this->createMock(StreamInterface::class);
        $stream->method('eof')->willReturn(false);
        $stream->method('read')->willThrowException(new RuntimeException('Interrupted'));
        $stream->expects(self::once())->method('close');
        $source = $this->createStub(SourceInterface::class);
        $source->method('open')->willReturn($stream);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Interrupted');
        (new Executor($source, $this->storage))->download(new OperationDownload($file));
    }

    /**
     * Verify that synchronization deletes only content absent from the source.
     */
    public function testSyncRemovesOrphanAndKeepsMatchingFile(): void
    {
        foreach (['keep', 'remove'] as $content) {
            file_put_contents($this->directory . '/' . md5($content), $content);
        }
        $source = $this->createStub(SourceInterface::class);
        $source->method('list')->willReturn([
            new SourceFile('test', null, null, 'keep', md5('keep'), null, 4, null, null),
        ]);

        $plan = (new Planner())->create($source, $this->storage);
        (new Executor($source, $this->storage))->execute($plan);

        self::assertTrue($this->storage->exists(md5('keep')));
        self::assertFalse($this->storage->exists(md5('remove')));
    }

    /**
     * Verify that purging multiple objects leaves the storage listing empty.
     */
    public function testPurgeRemovesAllStoredFiles(): void
    {
        foreach (['first', 'second'] as $content) {
            file_put_contents($this->directory . '/' . md5($content), $content);
        }

        $this->storage->purge();

        self::assertSame([], $this->storage->listFiles());
    }
}
