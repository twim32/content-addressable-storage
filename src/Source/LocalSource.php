<?php

namespace Eartal\ContentAddressableStorage\Source;

use Eartal\ContentAddressableStorage\FileScanner;
use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\StreamInterface;
use RuntimeException;

/**
 * Reads content and metadata from a local directory tree.
 */
readonly class LocalSource implements SourceInterface
{
    /**
     * Set the existing directory to scan. Construction does not read its contents.
     */
    public function __construct(private string $path)
    {
    }

    /**
     * Scan recursively and compute each file's MD5 checksum and MIME type.
     *
     * @return list<SourceFile>
     * @throws \UnexpectedValueException If a directory cannot be opened.
     */
    public function list(): array
    {
        $files = [];
        foreach (FileScanner::files($this->path) as $file) {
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

    /**
     * Open the listed local path in binary mode. The caller must close the stream.
     *
     * @throws RuntimeException If the file cannot be opened.
     */
    public function open(SourceFile $file): StreamInterface
    {
        $stream = fopen($file->path, 'rb');
        if ($stream === false) {
            throw new RuntimeException('Cannot open source file');
        }
        return Utils::streamFor($stream);
    }
}
