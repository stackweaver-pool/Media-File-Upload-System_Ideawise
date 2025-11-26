<?php

namespace App\DTO;

class FinalizeUploadRequest
{
    public function __construct(
        private readonly string $uploadId
    ) {}

    public static function fromPath(string $uploadId): self
    {
        if ($uploadId === '') {
            throw new \InvalidArgumentException('Missing uploadId');
        }

        return new self($uploadId);
    }

    public function getUploadId(): string
    {
        return $this->uploadId;
    }
}
