<?php

namespace Eartal\ContentAddressableStorage\Storage;

use Eartal\ContentAddressableStorage\FileScanner;
use Eartal\ContentAddressableStorage\Interfaces\StorageInterface;
use Psr\Http\Message\StreamInterface;
use RuntimeException;
use SplFileInfo;

/**
 * Stores content in a local directory using hashes as filenames.
 */
class Storage implements StorageInterface
{
    /**
     * Set the existing storage root. The caller is responsible for creating it.
     */
    public function __construct(private readonly string $path)
    {
    }

    /**
     * Collect files recursively, including files in nested directories.
     *
     * @return list<SplFileInfo>
     * @throws \UnexpectedValueException If a directory cannot be opened.
     */
    public function listFiles(): array
    {
        return iterator_to_array(FileScanner::files($this->path), false);
    }

    /**
     * Check for a path at the storage root without verifying the content checksum.
     */
    public function exists(string $hash): bool
    {
        return file_exists($this->getAbsolutePath($hash));
    }

    /**
     * Stream bytes to a temporary file, then rename it over the destination. The input remains open.
     *
     * @param string $hash Trusted filename without directory components.
     * @throws RuntimeException If the temporary file cannot be opened, filled or published.
     */
    public function write(string $hash, StreamInterface $stream): void
    {
        $path = $this->getAbsolutePath($hash);
        $temporary = $path . '.' . bin2hex(random_bytes(12)) . '.part';
        $destination = fopen($temporary, 'xb');

        if ($destination === false) {
            throw new RuntimeException('Cannot open destination file');
        }

        try {
            $this->copyStream($stream, $destination);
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

    /**
     * Copy from the current stream position, retrying partial writes until each chunk is complete.
     *
     * @param resource $destination Writable file handle owned by the caller.
     * @throws RuntimeException If a read or write makes no progress before end of input.
     */
    private function copyStream(StreamInterface $stream, $destination): void
    {
        while (!$stream->eof()) {
            $chunk = $stream->read(8192);
            if ($chunk === '') {
                if ($stream->eof()) {
                    return;
                }
                throw new RuntimeException('Unable to read stream');
            }

            $length = strlen($chunk);
            $offset = 0;
            while ($offset < $length) {
                $written = fwrite($destination, substr($chunk, $offset));
                if ($written === false || $written === 0) {
                    throw new RuntimeException('Cannot write file');
                }
                $offset += $written;
            }
        }
    }

    /**
     * Join the configured root and a trusted filename without normalizing either component.
     */
    public function getAbsolutePath(string $filename): string
    {
        return $this->path . DIRECTORY_SEPARATOR . $filename;
    }

    /**
     * Remove a file at the storage root if it exists. Missing files are ignored.
     */
    public function delete(string $filename): void
    {
        $path = $this->getAbsolutePath($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Delete all listed files recursively, including unrelated files, leaving directories in place.
     */
    public function purge(): void
    {
        foreach ($this->listFiles() as $file) {
            unlink($file->getPathname());
        }
    }
}
