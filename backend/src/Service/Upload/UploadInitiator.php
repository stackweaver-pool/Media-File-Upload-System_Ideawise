<?php

namespace App\Service\Upload;

use App\Entity\UploadSession;
use App\Enum\UploadStatus;
use App\Repository\UploadSessionRepository;
use App\Service\Monitoring\MonitoringService;
use Ramsey\Uuid\Uuid;

class UploadInitiator
{
    const CHUNK_SIZE = 1024 * 1024; // 1MB

    public function __construct(
        private UploadSessionRepository $repo,
        private MonitoringService $monitoring
    ) {}

    public function create(string $filename, int $size, string $mime): UploadSession
    {
        $id = Uuid::uuid4()->toString();
        $chunks = (int)ceil($size / self::CHUNK_SIZE);

        $session = new UploadSession(
            $id,
            $filename,
            $size,
            $mime,
            self::CHUNK_SIZE,
            $chunks
        );

        // Persist DB session
        $this->repo->save($session);

        // 🔥 Monitoring: New active upload
        $this->monitoring->incrementActive();

        return $session;
    }
}
