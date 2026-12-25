<?php

namespace Eartal\ContentAddressableStorage\Storage;

/**
 * Defines an optional mapping from a filename to a storage directory.
 */
interface DirectoryResolverInterface
{
    /**
     * Return the directory for this filename, or null to use the storage root.
     */
    public function resolve(string $filename): ?string;
}