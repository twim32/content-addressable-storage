<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Source\LocalSource;
use Eartal\ContentAddressableStorage\Storage\StorageFile;
use Exception;
use PHPUnit\Framework\TestCase;

class LocalSourceTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $this->source = new LocalSource('/media/eartal/5E432F9475218DF3/dev/backups/an-bn.ru/property_rent');
    }

    public function testListFiles()
    {
        var_dump($this->source->list());
    }

    /**
     * @throws Exception
     */
    public function testStorageFile()
    {
        $file = dirname(__DIR__, 2).'/tmp/0b375e78789ab63780c5fe0ec223172e';
        if(!file_exists($file)) throw new Exception("File doesn't exists");
        $f = StorageFile::fromPath($file);
        var_dump($f);
    }
}
