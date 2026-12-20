<?php

namespace Eartal\ContentAddressableStorage\Interfaces;

use Psr\Http\Message\StreamInterface;

interface StorageInterface
{
    public function __construct(string $path);
    public function exists(string $hash): bool;
    public function write(string $hash, StreamInterface $stream): void;
    public function listFiles(): array;
}