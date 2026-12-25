<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Interfaces\StorageInterface;

/**
 * Applies synchronization operations to a destination using the selected source.
 */
readonly class Executor
{
    /**
     * Bind the source and storage used to build the plan.
     */
    public function __construct(
        private SourceInterface $source,
        private StorageInterface $storage,
    ) {
    }

    /**
     * Run downloads before deletions. An exception stops execution without rolling back completed operations.
     */
    public function execute(Plan $plan): void
    {
        foreach ($plan->downloads as $operation) {
            $this->download($operation);
        }
        foreach ($plan->deletes as $operation) {
            $this->delete($operation);
        }
    }

    /**
     * Skip existing keys and close each opened stream even if storing its content fails.
     *
     * @throws \UnexpectedValueException If the file lacks a non-empty checksum.
     */
    public function download(OperationDownload $operation): void
    {
        $src = $operation->file;
        $hash = $src->requireHash();
        if ($this->storage->exists($hash)) {
            return;
        }

        $stream = $this->source->open($src);
        try {
            $this->storage->write($hash, $stream);
        } finally {
            $stream->close();
        }
    }

    /**
     * Ask the destination to remove the filename recorded in the plan.
     */
    public function delete(OperationDelete $operation): void
    {
        $this->storage->delete($operation->filename);
    }
}
