<?php

namespace Eartal\ContentAddressableStorage;

use FilesystemIterator;
use Generator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Shares recursive file traversal between local sources and storage.
 */
final class FileScanner
{
    /**
     * Yield files lazily, skipping directories and dot entries.
     *
     * @return Generator<int, SplFileInfo>
     * @throws \UnexpectedValueException If a directory cannot be opened.
     */
    public static function files(string $path): Generator
    {
        $directory = new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($directory) as $file) {
            if ($file->isFile()) {
                yield $file;
            }
        }
    }
}
