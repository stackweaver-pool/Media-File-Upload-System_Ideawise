<?php

namespace App\Service\Upload;

use App\Entity\UploadSession;
use App\Entity\StoredFile;
use App\Enum\UploadStatus;
use App\Infrastructure\RedisChunkTracker;
use App\Repository\StoredFileRepository;
use App\Repository\UploadSessionRepository;
use App\Service\Storage\FileStorageInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Filesystem\Filesystem;

class CleanupService
{
    private const INCOMPLETE_TIMEOUT_MINUTES = 30;
    private const FILE_RETENTION_DAYS       = 30;

    public function __construct(
        private readonly UploadSessionRepository $uploadSessions,
        private readonly StoredFileRepository $storedFiles,
        private readonly FileStorageInterface $storage,
        private readonly RedisChunkTracker $chunkTracker,
        private readonly EntityManagerInterface $em,
        private readonly Filesystem $filesystem
    ) {}

    /**
     * Cleanup uploads that never finished (>= 30min old).
     */
    public function cleanupIncompleteUploads(): void
    {
        $threshold = (new \DateTimeImmutable())
            ->modify('-'.self::INCOMPLETE_TIMEOUT_MINUTES.' minutes');

        $qb = $this->uploadSessions->createQueryBuilder('u');
        $qb->where('u.status != :completed')
            ->andWhere('u.createdAt < :threshold')
            ->setParameter('completed', UploadStatus::COMPLETED)
            ->setParameter('threshold', $threshold);

        /** @var UploadSession[] $sessions */
        $sessions = $qb->getQuery()->getResult();

        foreach ($sessions as $session) {
            $this->storage->deleteChunks($session->getUploadId());
            $this->chunkTracker->delete($session->getUploadId());
            $this->em->remove($session);
        }

        $this->em->flush();
    }

    /**
     * Cleanup stored files older than retention period.
     */
    public function cleanupOldFiles(): void
    {
        $threshold = (new \DateTimeImmutable())
            ->modify('-'.self::FILE_RETENTION_DAYS.' days');

        $qb = $this->storedFiles->createQueryBuilder('f');
        $qb->where('f.createdAt < :threshold')
           ->setParameter('threshold', $threshold);

        /** @var StoredFile[] $files */
        $files = $qb->getQuery()->getResult();

        foreach ($files as $file) {
            $path = $file->getPath();
            if ($this->filesystem->exists($path)) {
                $this->filesystem->remove($path);
            }
            $this->em->remove($file);
        }

        $this->em->flush();
    }
}
