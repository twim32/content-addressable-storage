<?php

namespace Eartal\ContentAddressableStorage\Interfaces;

use Eartal\ContentAddressableStorage\Source\SourceFile;
use Psr\Http\Message\StreamInterface;

interface SourceInterface
{
    /**
     * Get a list of files
     * @return SourceFile[]
     */
    public function list(): array;

    /**
     * Stream file
     * @param SourceFile $file
     */
    public function open(SourceFile $file): StreamInterface;
}