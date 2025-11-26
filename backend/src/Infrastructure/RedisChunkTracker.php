<?php

namespace App\Infrastructure;

use Predis\Client;

class RedisChunkTracker
{
    private const PREFIX = 'upload_chunks:';

    public function __construct(private Client $redis)
    {}

    public function markUploaded(string $uploadId, int $index): void
    {
        $this->redis->sadd(self::PREFIX.$uploadId, [$index]);
        $this->redis->expire(self::PREFIX.$uploadId, 86400);
    }

    public function getUploadedChunks(string $uploadId): array
    {
        return array_map('intval', $this->redis->smembers(self::PREFIX.$uploadId));
    }

    public function delete(string $uploadId): void
    {
        $this->redis->del([self::PREFIX.$uploadId]);
    }
}
