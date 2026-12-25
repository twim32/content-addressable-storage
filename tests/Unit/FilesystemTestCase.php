<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Storage\Storage;
use PHPUnit\Framework\TestCase;

abstract class FilesystemTestCase extends TestCase
{
    protected string $directory;
    protected Storage $storage;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/cas-' . bin2hex(random_bytes(12));
        mkdir($this->directory, 0700);
        $this->storage = new Storage($this->directory);
    }

    protected function tearDown(): void
    {
        foreach (new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        ) as $file) {
            if ($file->isDir()) {
                rmdir($file->getPathname());
            } else {
                unlink($file->getPathname());
            }
        }
        rmdir($this->directory);
    }
}
