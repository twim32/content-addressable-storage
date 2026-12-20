<?php

namespace Eartal\ContentAddressableStorage\Source;

use Eartal\ContentAddressableStorage\Interfaces\FileInterface;

final readonly class SourceFile implements FileInterface
{
    public function __construct(
        public string $source,
        public ?string $sourceId,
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

    public function getFilename(): string
    {
        return basename($this->path);
    }

    public function getExtension(): ?string
    {
        return pathinfo($this->path, PATHINFO_EXTENSION);
    }

    public function __toString(): string
    {
        return $this->path;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function getHash(): ?string
    {
        return $this->hash;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function getCreatedTime(): ?int
    {
        return $this->createdTime;
    }

    public function getFileExtension(): ?string
    {
        return $this->fileExtension;
    }
}