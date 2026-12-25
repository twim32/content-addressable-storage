<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Source\LocalSource;
use Eartal\ContentAddressableStorage\Storage\Storage;
use Eartal\ContentAddressableStorage\Sync\Planner;

final class PlannerTest extends FilesystemTestCase
{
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
}
