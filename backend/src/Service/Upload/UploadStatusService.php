<?php

namespace App\Service\Upload;

use App\Infrastructure\RedisChunkTracker;
use App\Repository\UploadSessionRepository;

class UploadStatusService
{
    public function __construct(
        private readonly UploadSessionRepository $sessions,
        private readonly RedisChunkTracker $chunks
    ) {}

    /**
     * Returns an array with overall status & progress info.
     */
    public function getStatus(string $uploadId): array
    {
        $session = $this->sessions->findOrFail($uploadId);
        $uploaded = $this->chunks->getUploadedChunks($uploadId);
        $uploadedCount = count($uploaded);

        $totalChunks = $session->getTotalChunks();
        $progress = $totalChunks > 0
            ? (int) round(($uploadedCount / $totalChunks) * 100)
            : 0;

        return [
            'uploadId'      => $uploadId,
            'status'        => $session->getStatus()->value,
            'totalChunks'   => $totalChunks,
            'uploadedChunks'=> $uploadedCount,
            'progress'      => $progress,
            'sizeBytes'     => $session->getSizeBytes(),
            'mimeType'      => $session->getMimeType(),
            'createdAt'     => $session->getCreatedAt()->format(DATE_ATOM),
            'completedAt'   => $session->getCompletedAt()?->format(DATE_ATOM),
        ];
    }
}
