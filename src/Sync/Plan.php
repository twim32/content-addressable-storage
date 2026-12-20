<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Source\SourceFile;
use SplFileInfo;

final readonly class Plan
{
    public function __construct(
        /** @var OperationDownload[] */
        public array $downloads,

        /** @var OperationDelete[] */
        public array $deletes,
    ) {}
}