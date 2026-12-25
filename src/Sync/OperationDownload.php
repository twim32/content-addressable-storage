<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Source\SourceFile;

/**
 * Identifies the source file selected to supply missing content.
 */
final readonly class OperationDownload
{
    /**
     * Keep the source metadata so the executor can open the file on demand.
     */
    public function __construct(public SourceFile $file)
    {

    }
}