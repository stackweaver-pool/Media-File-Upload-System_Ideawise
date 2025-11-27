<?php

namespace App\Controller;

use App\Service\Monitoring\MonitoringService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class MonitoringController extends AbstractController
{
    #[Route('/api/monitoring/metrics', methods: ['GET'])]
    public function metrics(MonitoringService $monitoring)
    {
        return $this->json($monitoring->getMetrics());
    }
}
