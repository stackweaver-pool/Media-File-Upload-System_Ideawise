<?php

namespace App\Controller;

use App\DTO\InitiateUploadRequest;
use App\DTO\ChunkUploadRequest;
use App\DTO\FinalizeUploadRequest;
use App\Logging\RequestLogger;
use App\Security\RateLimiter;
use App\Service\Upload\UploadInitiator;
use App\Service\Upload\ChunkReceiver;
use App\Service\Upload\UploadFinalizer;
use App\Service\Upload\UploadStatusService;
use App\Service\Monitoring\MonitoringService;
use App\Repository\UploadSessionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/uploads')]
class UploadController extends AbstractController
{
    public function __construct(
        private readonly UploadInitiator $initiator,
        private readonly UploadSessionRepository $sessions,
        private readonly ChunkReceiver $chunkReceiver,
        private readonly UploadFinalizer $finalizer,
        private readonly UploadStatusService $statusService,
        private readonly RateLimiter $rateLimiter,
        private readonly RequestLogger $logger,
        private readonly MonitoringService $monitoring   // ✅ ADDED
    ) {}

    // -------------------------
    // 1) INITIATE UPLOAD
    // -------------------------
    #[Route('/initiate', methods: ['POST'])]
    public function initiate(Request $request): JsonResponse
    {
        $this->rateLimiter->assertWithinLimit($request, 'upload_initiate');
        $this->logger->log($request, 'initiate');
    
        try {
            $payload = json_decode($request->getContent(), true);
            $dto = InitiateUploadRequest::fromArray($payload);
    
            $session = $this->initiator->create(
                $dto->getFilename(),
                $dto->getSizeBytes(),
                $dto->getMimeType()
            );
    
            // IMPORTANT: upload is now active
            $this->monitoring->incrementActive();
    
            return $this->json([
                'uploadId'        => $session->getUploadId(),
                'chunkSizeBytes'  => $session->getChunkSizeBytes(),
                'totalChunks'     => $session->getTotalChunks(),
            ], 201);
    
        } catch (\Throwable $e) {
            // Mark failed, but DO NOT decrement active (it was never incremented)
            $this->monitoring->incrementFailed();
    
            return $this->json([
                'error'   => 'Failed to initiate upload',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
    

    // -------------------------
    // 2) UPLOAD CHUNK
    // -------------------------
    #[Route('/{uploadId}/chunk', methods: ['POST'])]
    public function uploadChunk(string $uploadId, Request $request): JsonResponse
    {
        $this->rateLimiter->assertWithinLimit($request, 'upload_chunk');
        $this->logger->log($request, 'chunk_upload', $uploadId);

        try {
            $dto = ChunkUploadRequest::fromHttp(
                $uploadId,
                $request->query->get('index'),
                $request->getContent()
            );

            $session = $this->sessions->findOrFail($dto->getUploadId());

            $this->chunkReceiver->receive(
                $session, $dto->getIndex(), $dto->getRawContent()
            );

            return $this->json(['ok' => true]);

        } catch (\Throwable $e) {

            // 🔥 Monitoring for chunk failure
            $this->monitoring->incrementFailed();
            $this->monitoring->decrementActive();

            return $this->json([
                'error' => 'Failed to upload chunk',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    // -------------------------
    // 3) FINALIZE UPLOAD
    // -------------------------
    #[Route('/{uploadId}/finalize', methods: ['POST'])]
    public function finalize(string $uploadId, Request $request): JsonResponse
    {
        $this->rateLimiter->assertWithinLimit($request, 'upload_finalize');
        $this->logger->log($request, 'finalize', $uploadId);

        try {
            $dto = FinalizeUploadRequest::fromPath($uploadId);
            $session = $this->sessions->findOrFail($dto->getUploadId());
            $final = $this->finalizer->finalize($session);

            return $this->json([
                'uploadId' => $final->getUploadId(),
                'status' => $final->getStatus()->value,
                'checksum' => $final->getMd5Checksum(),
                'storedPath' => $final->getStoredPath(),
                'completedAt' => $final->getCompletedAt()?->format(DATE_ATOM),
            ]);

        } catch (\Throwable $e) {
            $this->monitoring->incrementFailed();
            $this->monitoring->decrementActive();

            return $this->json([
                'error' => 'Failed to finalize upload',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    // -------------------------
    // 4) STATUS CHECK
    // -------------------------
    #[Route('/{uploadId}/status', methods: ['GET'])]
    public function status(string $uploadId, Request $request): JsonResponse
    {
        $this->rateLimiter->assertWithinLimit($request, 'upload_status');
        $this->logger->log($request, 'status_check', $uploadId);

        try {
            $details = $this->statusService->getStatus($uploadId);
            return $this->json($details);

        } catch (\Throwable $e) {
            return $this->json([
                'error' => 'Failed to retrieve upload status',
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
