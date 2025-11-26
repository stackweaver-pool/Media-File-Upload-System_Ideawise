<?php

namespace App\Service\Upload;

use App\Entity\UploadSession;
use App\Enum\UploadStatus;
use App\Infrastructure\RedisChunkTracker;
use App\Repository\UploadSessionRepository;
use App\Service\Storage\FileStorageInterface;
use App\Service\Monitoring\MonitoringService;

class UploadFinalizer
{
    public function __construct(
        private FileStorageInterface $storage,
        private RedisChunkTracker $redis,
        private UploadSessionRepository $repo,
        private MonitoringService $monitoring,   // ✅ ADDED
        private string $finalPath
    ) {}

    public function finalize(UploadSession $session): UploadSession
    {
        $uploaded = $this->redis->getUploadedChunks($session->getUploadId());

        if (count($uploaded) !== $session->getTotalChunks()) {
            $this->monitoring->incrementFailed();
            $this->monitoring->decrementActive();
            throw new \RuntimeException("Missing chunks");
        }
    
        $target = "{$this->finalPath}/{$session->getUploadId()}";
    
        $this->storage->assembleChunks(
            $session->getUploadId(),
            $session->getTotalChunks(),
            $target
        );
    
        $checksum = md5_file($target);
    
        $session->setStatus(UploadStatus::COMPLETED);
        $session->setCompletedAt(new \DateTimeImmutable());
        $session->setStoredPath($target);
        $session->setMd5Checksum($checksum);
    
        // Monitoring
        $this->monitoring->incrementSuccess();
        $this->monitoring->decrementActive();
    
        $this->repo->save($session);
    
        $this->storage->deleteChunks($session->getUploadId());
        $this->redis->delete($session->getUploadId());
    
        return $session;
    }
}
