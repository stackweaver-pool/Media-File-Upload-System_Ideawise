<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: 'App\Repository\StoredFileRepository')]
#[ORM\Table(name: 'stored_files')]
#[ORM\UniqueConstraint(name: 'uniq_checksum', columns: ['checksum'])]
class StoredFile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64)]
    private string $checksum;

    #[ORM\Column(length: 255)]
    private string $path;

    #[ORM\Column(length: 255)]
    private string $originalFilename;

    #[ORM\Column(length: 128)]
    private string $mimeType;

    #[ORM\Column]
    private int $sizeBytes;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $lastAccessedAt;

    public function __construct(
        string $checksum,
        string $path,
        string $originalFilename,
        string $mimeType,
        int $sizeBytes
    ) {
        $this->checksum        = $checksum;
        $this->path            = $path;
        $this->originalFilename = $originalFilename;
        $this->mimeType        = $mimeType;
        $this->sizeBytes       = $sizeBytes;
        $this->createdAt       = new \DateTimeImmutable();
        $this->lastAccessedAt  = $this->createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChecksum(): string
    {
        return $this->checksum;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    public function touch(): void
    {
        $this->lastAccessedAt = new \DateTimeImmutable();
    }

    public function getLastAccessedAt(): \DateTimeImmutable
    {
        return $this->lastAccessedAt;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function getOriginalFilename(): string
    {
        return $this->originalFilename;
    }
}
