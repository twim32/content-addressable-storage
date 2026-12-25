<?php

namespace Eartal\ContentAddressableStorage\Interfaces;

use Psr\Http\Message\StreamInterface;

/**
 * Defines the destination operations used by the planner and executor.
 */
interface StorageInterface
{
    /**
     * Check whether the destination already contains the given content key.
     */
    public function exists(string $hash): bool;

    /**
     * Store the remaining bytes from the stream under the given hash. The caller owns the stream.
     */
    public function write(string $hash, StreamInterface $stream): void;

    /**
     * Remove the named object if present.
     */
    public function delete(string $filename): void;

    /**
     * List stored objects whose basenames serve as content keys.
     *
     * @return \SplFileInfo[]
     */
    public function listFiles(): array;
}
