<?php

namespace App\Entity;

use App\Enum\UploadStatus;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: 'App\Repository\UploadSessionRepository')]
#[ORM\Table(name: 'upload_session')]
class UploadSession
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(length: 255)]
    private string $originalFilename;

    #[ORM\Column]
    private int $sizeBytes;

    #[ORM\Column(length: 128)]
    private string $mimeType;

    #[ORM\Column(enumType: UploadStatus::class)]
    private UploadStatus $status;

    #[ORM\Column]
    private int $chunkSizeBytes;

    #[ORM\Column]
    private int $totalChunks;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $completedAt = null;

    #[ORM\Column(nullable: true)]
    private ?string $storedPath = null;

    #[ORM\Column(nullable: true)]
    private ?string $md5Checksum = null;

    public function __construct(
        string $id,
        string $originalFilename,
        int $sizeBytes,
        string $mimeType,
        int $chunkSizeBytes,
        int $totalChunks
    ) {
        $this->id               = $id;
        $this->originalFilename = $originalFilename;
        $this->sizeBytes        = $sizeBytes;
        $this->mimeType         = $mimeType;
        $this->chunkSizeBytes   = $chunkSizeBytes;
        $this->totalChunks      = $totalChunks;
        $this->createdAt        = new \DateTimeImmutable();
        $this->status           = UploadStatus::IN_PROGRESS;
    }

    // ---------------------------
    // Getters / Setters
    // ---------------------------

    public function getUploadId(): string
    {
        return $this->id;
    }

    public function getOriginalFilename(): string
    {
        return $this->originalFilename;
    }

    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function getStatus(): UploadStatus
    {
        return $this->status;
    }

    public function setStatus(UploadStatus $status): void
    {
        $this->status = $status;
    }

    public function getChunkSizeBytes(): int
    {
        return $this->chunkSizeBytes;
    }

    public function getTotalChunks(): int
    {
        return $this->totalChunks;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getCompletedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }

    public function setCompletedAt(?\DateTimeImmutable $completedAt): void
    {
        $this->completedAt = $completedAt;
    }

    public function getStoredPath(): ?string
    {
        return $this->storedPath;
    }

    public function setStoredPath(?string $storedPath): void
    {
        $this->storedPath = $storedPath;
    }

    public function getMd5Checksum(): ?string
    {
        return $this->md5Checksum;
    }

    public function setMd5Checksum(?string $checksum): void
    {
        $this->md5Checksum = $checksum;
    }
}
