<?php

namespace App\Tests\Service\Monitoring;

use App\Service\Monitoring\MonitoringService;
use PHPUnit\Framework\TestCase;
use Predis\Client;

class MonitoringServiceTest extends TestCase
{
    public function testGetMetricsCalculatesSuccessRateAndUsesDefaults()
    {
        $redis = $this->getMockBuilder(Client::class)
            ->onlyMethods(['__call'])
            ->getMock();

        $redis->method('__call')->willReturnMap([
            ['get', ['metrics:uploads:success'], 8],
            ['get', ['metrics:uploads:failed'], 4],
            ['get', ['metrics:uploads:active'], 2],
        ]);

        $service = new MonitoringService($redis);
        $metrics = $service->getMetrics();

        $this->assertEquals(8, $metrics['success']);
        $this->assertEquals(4, $metrics['failed']);
        $this->assertEquals(2, $metrics['active']);
        $this->assertEquals(66.67, $metrics['successRate']);
    }
}
