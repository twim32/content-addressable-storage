<?php

namespace Eartal\ContentAddressableStorage\Source;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use FilesystemIterator;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\StreamInterface;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

readonly class LocalSource implements SourceInterface
{
    public function __construct(private string $path){}

    public function list(): array
    {
        $directory = new RecursiveDirectoryIterator(
            $this->path,
            FilesystemIterator::SKIP_DOTS
        );

        $iterator = new RecursiveIteratorIterator($directory, RecursiveIteratorIterator::LEAVES_ONLY);

        $files = [];

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $files[] = new SourceFile(
                'local',
                null,
                $file->getPathname(),
                $file->getFilename(),
                md5_file($file->getPathname()),
                mime_content_type($file->getPathname()),
                $file->getSize(),
                $file->getCTime(),
                $file->getExtension(),
            );
        }
        return $files;
    }

    public function open(SourceFile $file): StreamInterface
    {
        $stream = fopen($file->path, 'rb');
        if ($stream === false) {
            throw new RuntimeException('Cannot open source file');
        }
        return Utils::streamFor($stream);
    }
}