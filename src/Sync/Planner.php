<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Interfaces\StorageInterface;

/**
 * Compares source checksums with stored filenames without modifying the destination.
 */
class Planner
{
    /**
     * Plan one download per missing hash using its first source file. Schedule deletion of every unreferenced filename.
     *
     * @throws \UnexpectedValueException If any source file lacks a non-empty checksum.
     */
    public function create(SourceInterface $source, StorageInterface $storage): Plan
    {
        $wanted = [];
        foreach ($source->list() as $file) {
            $wanted[$file->requireHash()] ??= $file;
        }

        $stored = [];
        $deletes = [];
        foreach ($storage->listFiles() as $file) {
            $hash = $file->getFilename();
            $stored[$hash] = true;
            if (!isset($wanted[$hash])) {
                $deletes[] = new OperationDelete($hash);
            }
        }

        $downloads = [];
        foreach ($wanted as $hash => $file) {
            if (!isset($stored[$hash])) {
                $downloads[] = new OperationDownload($file);
            }
        }

        return new Plan($downloads, $deletes);
    }
}
