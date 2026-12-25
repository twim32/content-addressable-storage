<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Source\SourceFile;
use Eartal\ContentAddressableStorage\Source\LocalSource;
use Eartal\ContentAddressableStorage\Storage\Storage;
use Eartal\ContentAddressableStorage\Sync\Planner;

/**
 * Checks the changes proposed for different source and storage listings.
 */
final class PlannerTest extends FilesystemTestCase
{
    /**
     * Verify that shared content produces no operation while missing and obsolete keys do.
     */
    public function testPlansOnlyMissingAndObsoleteContent(): void
    {
        mkdir($this->directory . '/source');
        mkdir($this->directory . '/destination');
        foreach (['new', 'shared'] as $name) {
            file_put_contents($this->directory . '/source/' . $name, $name);
        }
        foreach (['old', 'shared'] as $name) {
            file_put_contents($this->directory . '/destination/' . md5($name), $name);
        }

        $plan = (new Planner())->create(
            new LocalSource($this->directory . '/source'),
            new Storage($this->directory . '/destination')
        );

        self::assertCount(1, $plan->downloads);
        self::assertSame(md5('new'), $plan->downloads[0]->file->hash);
        self::assertCount(1, $plan->deletes);
        self::assertSame(md5('old'), $plan->deletes[0]->filename);
    }

    /**
     * Verify that the first of two identical files supplies the only download.
     */
    public function testDuplicateContentSchedulesOneDownload(): void
    {
        $source = $this->createStub(SourceInterface::class);
        $first = new SourceFile('test', null, null, 'a', md5('same'), null, 4, null, null);
        $second = new SourceFile('test', null, null, 'b', md5('same'), null, 4, null, null);
        $source->method('list')->willReturn([$first, $second]);

        $plan = (new Planner())->create($source, $this->storage);

        self::assertCount(1, $plan->downloads);
        self::assertSame($first, $plan->downloads[0]->file);
    }

    /**
     * Reject an incomplete source listing before it can produce a deletion plan.
     */
    public function testMissingHashStopsPlanning(): void
    {
        $source = $this->createStub(SourceInterface::class);
        $source->method('list')->willReturn([
            new SourceFile('test', null, null, 'unknown', null, null, null, null, null),
        ]);

        $this->expectException(\UnexpectedValueException::class);
        (new Planner())->create($source, $this->storage);
    }
}
