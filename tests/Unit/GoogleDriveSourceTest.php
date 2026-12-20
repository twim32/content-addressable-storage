<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Storage\Storage;
use Eartal\ContentAddressableStorage\Tests\Unit\TestFactory;
use PHPUnit\Framework\TestCase;

class GoogleDriveSourceTest extends TestCase
{
    public function setUp(): void
    {
        $this->source = TestFactory::getGoogleDriveSource();
    }

    public function testGetFiles()
    {
        $files = $this->source->list();
        var_dump($files);
        $this->assertCount(34, $files);
        $this->assertContainsOnlyInstancesOf(SourceFile::class, $files);

//        $executor = TestFactory::getExecutor(TestFactory::getGoogleDriveSource());
//        foreach($files as $file) {
//            $executor->download($file);
//        }
    }

    public function testLocalSync()
    {
        $src = TestFactory::getLocalSource();
        $executor = TestFactory::getExecutor($src);

        foreach($src->list() as $file) {
            $executor->download($file);
        }
    }

    public function testSize()
    {
        $storage = TestFactory::getLocalStorage();
        $files = $storage->listFiles();
    }

    public function testMusic()
    {
        $storage = new Storage('/media/eartal/5E432F9475218DF3/memories');
        $files = $storage->listFiles();

        $result = [];
        foreach($files as $file) {
            $hash = md5_file($file->getPathname());
            if(isset($result[$hash])) {
                $result[$hash]++;
            } else {
                $result[$hash] = 1;
            }
        }

        $duplicates = array_filter($result, function($count) {
            return $count > 1;
        });

        var_dump($duplicates);
    }
}
