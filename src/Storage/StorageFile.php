<?php

namespace Eartal\ContentAddressableStorage\Storage;

use Eartal\ContentAddressableStorage\Interfaces\FileInterface;

/**
 * Immutable snapshot of metadata for a stored file.
 */
final readonly class StorageFile implements FileInterface
{
    /**
     * Capture the supplied metadata without reading the filesystem.
     *
     * @param string|null $path Local path used by the path-based accessors.
     * @param string|null $filename Recorded name, independent of the path.
     * @param string|null $hash Content checksum, if available.
     * @param int|null $size File size in bytes.
     */
    public function __construct(
        public ?string $path,
        public ?string $filename,
        public ?string $hash,
        public ?string $mimeType,
        public ?int $size,
        public ?string $createdTime,
        public ?string $fileExtension,
    )
    {
    }

    /**
     * Extract the basename from a non-null path. For pathless records, read $filename directly.
     */
    public function getFilename(): string
    {
        return basename($this->path);
    }

    /**
     * Extract the suffix from a non-null path, returning an empty string if it has no extension.
     */
    public function getExtension(): ?string
    {
        return pathinfo($this->path, PATHINFO_EXTENSION);
    }

    /**
     * Return the local path as a string.
     *
     * @throws \TypeError If the record has no path.
     */
    public function __toString(): string
    {
        return $this->path;
    }

    /**
     * Return the local path, or null for a file without a local representation.
     */
    public function getPath(): ?string
    {
        return $this->path;
    }

    /**
     * Return the content checksum when available, without reading the file.
     */
    public function getHash(): ?string
    {
        return $this->hash;
    }

    /**
     * Return the reported media type, or null if unknown.
     */
    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    /**
     * Return the file size in bytes, or null if unknown.
     */
    public function getSize(): ?int
    {
        return $this->size;
    }

    /**
     * Return the timestamp as supplied by the adapter. Local files use the inode change time.
     */
    public function getCreatedTime(): ?int
    {
        return $this->createdTime;
    }

    /**
     * Return the extension recorded in metadata, which may differ from the path suffix.
     */
    public function getFileExtension(): ?string
    {
        return $this->fileExtension;
    }
}