<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Source\LocalSource;
use Eartal\ContentAddressableStorage\Storage\Storage;
use Eartal\ContentAddressableStorage\Sync\Executor;
use Eartal\ContentAddressableStorage\Sync\Planner;

/**
 * Exercises planning and execution together against local directories.
 */
final class SynchronizationTest extends FilesystemTestCase
{
    /**
     * Verify that identical files share one stored copy and a repeat sync has no work.
     */
    public function testDuplicateContentIsStoredOnceAndSecondSyncIsEmpty(): void
    {
        mkdir($this->directory . '/source');
        mkdir($this->directory . '/destination');
        $source = new LocalSource($this->directory . '/source');
        $storage = new Storage($this->directory . '/destination');
        $content = str_repeat('x', 8192);
        foreach (['a', 'b'] as $name) {
            file_put_contents($this->directory . '/source/' . $name, $content);
        }

        $planner = new Planner();
        (new Executor($source, $storage))->execute($planner->create($source, $storage));

        self::assertCount(1, $storage->listFiles());
        self::assertSame($content, file_get_contents($storage->getAbsolutePath(md5($content))));
        $next = $planner->create($source, $storage);
        self::assertSame([], $next->downloads);
        self::assertSame([], $next->deletes);
    }
}
