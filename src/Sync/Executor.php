<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Storage\Storage;

readonly class Executor
{
    public function __construct(
        private SourceInterface $source,
        private Storage         $storage
    )
    {
    }

    public function execute(Plan $plan): void
    {
        foreach($plan->downloads as $operation)
            $this->download($operation);
        foreach($plan->deletes as $operation)
            $this->delete($operation);
    }


    public function download(OperationDownload $operation): void
    {
        $src = $operation->file;
        if($this->storage->exists($src->hash))
            return;
        $stream = $this->source->open($src);
        try {
            $this->storage->write($src->hash, $stream);
        } finally {
            $stream->close();
        }
    }

    public function delete(OperationDelete $operation): void
    {
        $this->storage->delete($operation->filename);
    }
}