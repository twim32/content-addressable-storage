<?php

namespace Eartal\ContentAddressableStorage\Sync;

/**
 * Identifies a stored object absent from the source listing.
 */
final readonly class OperationDelete
{
    /**
     * Record the destination basename to remove during execution.
     */
    public function __construct(public string $filename)
    {
    }
}