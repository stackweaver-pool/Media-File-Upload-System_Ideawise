<?php

namespace App\Service\Storage;

interface FileStorageInterface
{
    public function storeChunk(string $uploadId, int $index, string $binary): void;
    public function assembleChunks(string $uploadId, int $totalChunks, string $targetPath): void;
    public function deleteChunks(string $uploadId): void;
    public function getChunkPath(string $uploadId, int $index): string;
}
