<?php

namespace App\Tests\Security;

use App\Security\RateLimiter;
use PHPUnit\Framework\TestCase;
use Predis\Client;
use Symfony\Component\HttpFoundation\Request;

class RateLimiterTest extends TestCase
{
    public function testAllowsFirstTenRequestsAndBlocksEleventh()
    {
        $redis = $this->getMockBuilder(Client::class)
            ->onlyMethods(['__call'])
            ->getMock();

        $redis->method('__call')
            ->willReturnCallback(function ($method, $args) {
                static $counter = 0;

                if ($method === 'incr') {
                    $counter++;
                    return $counter;
                }

                if ($method === 'expire') {
                    return true;
                }

                return null;
            });

        $limiter = new RateLimiter($redis);

        $request = new Request([], [], [], [], [], ['REMOTE_ADDR' => '127.0.0.1']);

        // First 10 succeed
        for ($i = 0; $i < 10; $i++) {
            $limiter->assertWithinLimit($request, 'upload_test');
        }

        // 11th fails
        $this->expectException(\RuntimeException::class);
        $limiter->assertWithinLimit($request, 'upload_test');
    }
}
