<?php

namespace App\Logging;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;

class RequestLogger
{
    public function __construct(private readonly LoggerInterface $logger)
    {}

    public function log(
        Request $request,
        string $operation,
        ?string $uploadId = null,
        string $level = 'info'
    ): void {
        $context = [
            'ip'         => $request->getClientIp(),
            'user_agent' => $request->headers->get('User-Agent'),
            'method'     => $request->getMethod(),
            'path'       => $request->getPathInfo(),
            'operation'  => $operation,
            'upload_id'  => $uploadId,
        ];

        $message = sprintf(
            'Upload operation "%s" from %s %s',
            $operation,
            $context['ip'] ?? 'unknown',
            $context['user_agent'] ?? 'n/a'
        );

        $this->logger->log($level, $message, $context);
    }
}
