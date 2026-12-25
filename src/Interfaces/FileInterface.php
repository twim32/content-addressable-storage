<?php

namespace Eartal\ContentAddressableStorage\Interfaces;

/**
 * Describes file metadata shared by source and storage records.
 */
interface FileInterface
{
    /**
     * Return the local path, or null for a file without a local representation.
     */
    public function getPath(): ?string;
    /**
     * Return the filename without its directory when available.
     */
    public function getFilename(): ?string;
    /**
     * Return the content checksum when available, without reading the file.
     */
    public function getHash(): ?string;
    /**
     * Return the reported media type, or null if unknown.
     */
    public function getMimeType(): ?string;
    /**
     * Return the file size in bytes, or null if unknown.
     */
    public function getSize(): ?int;
    /**
     * Return the timestamp as supplied by the adapter. Local files use the inode change time.
     */
    public function getCreatedTime(): ?int;
    /**
     * Return the extension recorded in metadata, which may differ from the path suffix.
     */
    public function getFileExtension(): ?string;
}