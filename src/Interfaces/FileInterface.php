<?php

namespace Eartal\ContentAddressableStorage\Interfaces;

interface FileInterface
{
    public function getPath(): ?string;
    public function getFilename(): ?string;
    public function getHash(): ?string;
    public function getMimeType(): ?string;
    public function getSize(): ?int;
    public function getCreatedTime(): ?int;
    public function getFileExtension(): ?string;
}