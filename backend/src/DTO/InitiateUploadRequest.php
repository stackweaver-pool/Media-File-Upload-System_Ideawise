<?php

namespace App\DTO;

class InitiateUploadRequest
{
    public function __construct(
        private readonly string $filename,
        private readonly int $sizeBytes,
        private readonly string $mimeType
    ) {}

    public static function fromArray(array $data): self
    {
        if (empty($data['filename']) || !is_string($data['filename'])) {
            throw new \InvalidArgumentException('Invalid filename');
        }

        if (!isset($data['sizeBytes']) || !is_int($data['sizeBytes']) || $data['sizeBytes'] <= 0) {
            throw new \InvalidArgumentException('Invalid sizeBytes');
        }

        if (empty($data['mimeType']) || !is_string($data['mimeType'])) {
            throw new \InvalidArgumentException('Invalid mimeType');
        }

        return new self(
            $data['filename'],
            $data['sizeBytes'],
            $data['mimeType'],
        );
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }
}
