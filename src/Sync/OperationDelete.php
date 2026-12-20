<?php

namespace Eartal\ContentAddressableStorage\Sync;

final readonly class OperationDelete
{
    public function __construct(public string $filename)
    {
    }
}