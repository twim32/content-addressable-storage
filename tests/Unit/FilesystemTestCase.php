<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Storage\Storage;
use PHPUnit\Framework\TestCase;

/**
 * Isolates filesystem tests in a private directory per test.
 */
abstract class FilesystemTestCase extends TestCase
{
    protected string $directory;
    protected Storage $storage;

    /**
     * Create a fresh storage root and bind the test storage instance to it.
     */
    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/cas-' . bin2hex(random_bytes(12));
        mkdir($this->directory, 0700);
        $this->storage = new Storage($this->directory);
    }

    /**
     * Remove fixture files before their parent directories, then remove the test root.
     */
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
