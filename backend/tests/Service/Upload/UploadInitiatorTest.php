<?php

namespace App\Tests\Service\Upload;

use App\Service\Upload\UploadInitiator;
use App\Repository\UploadSessionRepository;
use App\Service\Monitoring\MonitoringService;
use PHPUnit\Framework\TestCase;

class UploadInitiatorTest extends TestCase
{
    public function testCreateBuildsSessionWithCorrectChunksAndStoresIt()
    {
        $repo = $this->createMock(UploadSessionRepository::class);
        $monitoring = $this->createMock(MonitoringService::class);

        $repo->expects($this->once())->method('save');

        $initiator = new UploadInitiator($repo, $monitoring);

        $session = $initiator->create('file.jpg', 5_000_000, 'image/jpeg');

        $this->assertEquals('file.jpg', $session->getOriginalFilename());
        $this->assertEquals(5_000_000, $session->getSizeBytes());
        $this->assertEquals(5, $session->getTotalChunks()); // 5 MB file, 1 MB chunks
    }
}
