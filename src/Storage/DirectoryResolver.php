<?php

namespace Eartal\ContentAddressableStorage\Storage;

/**
 * Default directory mapping for a flat storage layout.
 */
class DirectoryResolver implements DirectoryResolverInterface
{
    /**
     * Return null for every filename so no subdirectory is selected.
     */
    public function resolve(string $filename): ?string
    {
        return null;
    }
}