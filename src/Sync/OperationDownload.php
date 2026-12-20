<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Source\SourceFile;

final readonly class OperationDownload
{
    public function __construct(public SourceFile $file)
    {

    }
}