<?php

namespace Eartal\ContentAddressableStorage\Interfaces;

use Eartal\ContentAddressableStorage\Source\SourceFile;
use Psr\Http\Message\StreamInterface;

/**
 * Provides metadata for planning and opens content on demand during execution.
 */
interface SourceInterface
{
    /**
     * Enumerate the complete source. Missing entries may cause stored content to be deleted.
     *
     * @return SourceFile[] Files visible to this source.
     */
    public function list(): array;

    /**
     * Open a listed file for reading. The caller must close the returned stream.
     */
    public function open(SourceFile $file): StreamInterface;
}