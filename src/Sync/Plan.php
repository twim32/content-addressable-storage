<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Source\SourceFile;
use SplFileInfo;

/**
 * Immutable lists of proposed changes that can be inspected before execution.
 */
final readonly class Plan
{
    /**
     * Group downloads and deletions in execution order within each list.
     *
     * @param OperationDownload[] $downloads Missing content to fetch.
     * @param OperationDelete[] $deletes Stored objects to remove after downloads.
     */
    public function __construct(
        /** @var OperationDownload[] */
        public array $downloads,

        /** @var OperationDelete[] */
        public array $deletes,
    ) {}
}