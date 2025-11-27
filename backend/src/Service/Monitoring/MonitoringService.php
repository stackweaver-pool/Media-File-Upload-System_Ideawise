<?php

namespace App\Service\Monitoring;

use Predis\Client;

class MonitoringService
{
    public function __construct(private readonly Client $redis) {}

    // ----------------------------------------------------
    // Upload Metrics
    // ----------------------------------------------------
    public function incrementSuccess(): void
    {
        $this->redis->incr('metrics:uploads:success');
    }

    public function incrementFailed(): void
    {
        $this->redis->incr('metrics:uploads:failed');
    }

    public function incrementActive(): void
    {
        $this->redis->incr('metrics:uploads:active');
    }

    public function decrementActive(): void
    {
        $this->redis->decr('metrics:uploads:active');
    }

    public function getMetrics(): array
    {
        $success = (int) $this->redis->get('metrics:uploads:success');
        $failed  = (int) $this->redis->get('metrics:uploads:failed');
        $active  = (int) $this->redis->get('metrics:uploads:active');

        $total = max(1, $success + $failed);
        $successRate = round(($success / $total) * 100, 2);

        return [
            'success'     => $success,
            'failed'      => $failed,
            'active'      => $active,
            'successRate' => $successRate,
            'systemLoad'  => $this->getSystemLoad(),
        ];
    }

    // ----------------------------------------------------
    // System Monitoring (CPU + Memory)
    // ----------------------------------------------------
    private function getSystemLoad(): array
    {
        $cpu = $this->getCpuLoad();
        return [
            'cpu'        => $cpu ?? 0,
            'memory'     => memory_get_usage(true),
            'peakMemory' => memory_get_peak_usage(true),
            'platform'   => PHP_OS,
            'isWindows'  => strtoupper(substr(PHP_OS, 0, 3)) === 'WIN',
        ];
    }

    // ----------------------------------------------------
    // Cross-Platform CPU Detection
    // ----------------------------------------------------
    private function getCpuLoad(): ?float
    {
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

        return $isWindows
            ? $this->getWindowsCpuLoad()
            : $this->getUnixCpuLoad();
    }

    // Linux & macOS
    private function getUnixCpuLoad(): ?float
    {
        if (!function_exists('sys_getloadavg')) {
            return null;
        }

        try {
            $load = sys_getloadavg();
            return $load[0] ?? null;
        } catch (\Throwable) {
            return null;
        }
    }

    // Windows CPU %
    private function getWindowsCpuLoad(): ?float
    {
        try {
            $output = @shell_exec("wmic cpu get LoadPercentage /value");
            if (!$output) {
                return null;
            }

            if (preg_match('/LoadPercentage=(\d+)/', $output, $m)) {
                return (float) $m[1];
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }
}
