<?php

namespace App\Service\Storage;

use Symfony\Component\Filesystem\Filesystem;

class LocalFileStorage implements FileStorageInterface
{
    public function __construct(private string $basePath)
    {
    }

    public function getChunkPath(string $uploadId, int $index): string
    {
        return "{$this->basePath}/chunks/{$uploadId}/" . sprintf('%06d.chunk', $index);
    }

    public function storeChunk(string $uploadId, int $index, string $binary): void
    {
        $fs = new Filesystem();
        $path = $this->getChunkPath($uploadId, $index);

        $fs->mkdir(dirname($path));
        $fs->dumpFile($path, $binary);
    }

    public function assembleChunks(string $uploadId, int $totalChunks, string $targetPath): void
    {
        $fs = new Filesystem();
        $fs->mkdir(dirname($targetPath));

        $target = fopen($targetPath, 'wb');

        for ($i = 0; $i < $totalChunks; $i++) {
            $chunk = fopen($this->getChunkPath($uploadId, $i), 'rb');
            stream_copy_to_stream($chunk, $target);
            fclose($chunk);
        }

        fclose($target);
    }

    public function deleteChunks(string $uploadId): void
    {
        $fs = new Filesystem();
        $fs->remove("{$this->basePath}/chunks/{$uploadId}");
    }
}
