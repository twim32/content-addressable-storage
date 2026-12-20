<?php

namespace Eartal\ContentAddressableStorage\Storage;

interface DirectoryResolverInterface
{
    public function resolve(string $filename): ?string;
}