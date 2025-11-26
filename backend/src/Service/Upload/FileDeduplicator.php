<?php

namespace App\Service\Upload;

use App\Entity\StoredFile;
use App\Repository\StoredFileRepository;
use Symfony\Component\Filesystem\Filesystem;

class FileDeduplicator
{
    public function __construct(
        private readonly StoredFileRepository $storedFileRepository,
        private readonly Filesystem $filesystem
    ) {}

    /**
     * @return string Final path that should be associated with this upload.
     */
    public function deduplicate(
        string $checksum,
        string $temporaryPath,
        string $originalFilename,
        string $mimeType,
        int $sizeBytes
    ): string {
        $existing = $this->storedFileRepository->findByChecksum($checksum);

        if ($existing instanceof StoredFile) {
            // We already have this file, discard temp one
            if ($this->filesystem->exists($temporaryPath)) {
                $this->filesystem->remove($temporaryPath);
            }

            $existing->touch();
            $this->storedFileRepository->save($existing);

            return $existing->getPath();
        }

        // New file, register it
        $stored = new StoredFile(
            $checksum,
            $temporaryPath,
            $originalFilename,
            $mimeType,
            $sizeBytes
        );

        $this->storedFileRepository->save($stored);

        return $temporaryPath;
    }
}
