<?php

namespace Eartal\ContentAddressableStorage\Storage;

use Eartal\ContentAddressableStorage\Interfaces\StorageInterface;
use FilesystemIterator;
use Psr\Http\Message\StreamInterface;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

class Storage implements StorageInterface
{
    public function __construct(private string $path)
    {

    }

    /**
     * @return SplFileInfo[]
     */
    public function listFiles(): array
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
            $files[] = $file;
        }
        return $files;
    }

    public function exists(string $hash): bool
    {
        return file_exists($this->getAbsolutePath($hash));
    }

    public function write(string $hash, StreamInterface $stream): void
    {
        $path = $this->getAbsolutePath($hash);
        $temporary = $path . '.' . bin2hex(random_bytes(12)) . '.part';
        $destination = fopen($temporary, 'xb');

        if ($destination === false) {
            throw new RuntimeException('Cannot open destination file');
        }

        try {
            while (!$stream->eof()) {
                $chunk = $stream->read(8192);

                if ($chunk === '' && $stream->eof()) {
                    break;
                }
                if ($chunk === '') {
                    throw new RuntimeException('Unable to read stream');
                }

                $offset = 0;
                $length = strlen($chunk);

                while ($offset < $length) {
                    $written = fwrite(
                        $destination,
                        substr($chunk, $offset)
                    );

                    if ($written === false || $written === 0) {
                        throw new RuntimeException('Cannot write file');
                    }

                    $offset += $written;
                }
            }
            if (!fclose($destination) || !rename($temporary, $path)) {
                throw new RuntimeException('Cannot finalize file');
            }
        } finally {
            if (is_resource($destination)) {
                fclose($destination);
            }
            if (file_exists($temporary)) {
                unlink($temporary);
            }
        }
    }

    public function getAbsolutePath(string $filename): string
    {
        return $this->path . DIRECTORY_SEPARATOR . $filename;
    }

    public function delete(string $filename): void
    {
        if(!$this->exists($filename)) return;
        unlink($this->getAbsolutePath($filename));
    }

    public function purge(): void
    {
        foreach ($this->listFiles() as $file) {
            unlink($file->getPathname());
        }
    }
}