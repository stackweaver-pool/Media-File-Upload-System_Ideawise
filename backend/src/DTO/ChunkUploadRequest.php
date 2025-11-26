<?php

namespace App\DTO;

class ChunkUploadRequest
{
    public function __construct(
        private readonly string $uploadId,
        private readonly int $index,
        private readonly string $rawContent
    ) {}

    public static function fromHttp(
        string $uploadId,
        int|string|null $index,
        string $content
    ): self {
        if ($uploadId === '') {
            throw new \InvalidArgumentException('Missing uploadId');
        }

        if ($index === null || !is_numeric($index)) {
            throw new \InvalidArgumentException('Missing or invalid chunk index');
        }

        $idx = (int) $index;
        if ($idx < 0) {
            throw new \InvalidArgumentException('Chunk index must be >= 0');
        }

        if ($content === '') {
            throw new \InvalidArgumentException('Chunk payload is empty');
        }

        return new self($uploadId, $idx, $content);
    }

    public function getUploadId(): string
    {
        return $this->uploadId;
    }

    public function getIndex(): int
    {
        return $this->index;
    }

    public function getRawContent(): string
    {
        return $this->rawContent;
    }
}
