<?php

namespace App\Security;

use Predis\Client;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class RateLimiter
{
    // Different limits for different operations
    private const LIMITS = [
        'upload_initiate' => 20,  // Allow more initiate requests (for multiple files)
        'upload_chunk' => 60,     // Allow more chunk requests (chunks are the bulk)
        'upload_finalize' => 20,  // Allow more finalize requests
        'upload_status' => 30,    // Status checks
        'default' => 10,
    ];
    
    private const WINDOW_SECONDS = 60;

    public function __construct(private readonly Client $redis)
    {}

    public function assertWithinLimit(Request $request, string $operationKey = 'default'): void
    {
        $ip = $request->getClientIp() ?? 'unknown';
        $key = sprintf('rate:%s:%s', $operationKey, $ip);

        $limit = self::LIMITS[$operationKey] ?? self::LIMITS['default'];
        
        $current = $this->redis->incr($key);

        if ($current === 1) {
            $this->redis->expire($key, self::WINDOW_SECONDS);
        }

        if ($current > $limit) {
            // Calculate remaining time in the window
            $ttl = $this->redis->ttl($key);
            $retryAfter = max(1, $ttl > 0 ? $ttl : self::WINDOW_SECONDS);
            
            throw new TooManyRequestsHttpException(
                $retryAfter,
                sprintf('Upload rate limit exceeded (%d/%d requests per minute). Please wait %d seconds.', $current, $limit, $retryAfter)
            );
        }
    }
}
