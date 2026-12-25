<?php

namespace Eartal\ContentAddressableStorage\Sync;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Interfaces\StorageInterface;
use Eartal\ContentAddressableStorage\Source\SourceFile;
use SplFileInfo;

class Planner
{
    public function create(
        SourceInterface $source,
        StorageInterface $storage,
    ): Plan
    {
        $srcFiles = $source->list();
        $dstFiles = $storage->listFiles();

        return new Plan(
            $this->getAdded($srcFiles, $dstFiles),
            $this->getDeleted($srcFiles, $dstFiles)
        );
    }

    /**
     * @param SourceFile[] $src
     * @param SplFileInfo[] $dst
     * @return OperationDownload[]
     */
    private function getAdded(array $src, array $dst): array
    {
        $existing = array_map(fn(SplFileInfo $file) => $file->getFilename(), $dst);

        $operations = [];
        foreach($src as $file) {
            if (!in_array($file->hash, $existing)) {
                $operations[] = new OperationDownload($file);
            }
        }
        return $operations;
    }

    /**
     * @param SourceFile[] $src
     * @param SplFileInfo[] $dst
     * @return OperationDelete[]
     */
    private function getDeleted(array $src, array $dst): array
    {
        $existing = array_map(fn(SourceFile $file) => $file->hash, $src);

        $deleted = [];
        foreach($dst as $file) {
            if (!in_array($file->getFilename(), $existing)) {
                $deleted[] = new OperationDelete($file->getFilename());
            }
        }
        return $deleted;
    }
}