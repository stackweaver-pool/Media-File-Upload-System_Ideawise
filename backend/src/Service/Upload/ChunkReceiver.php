<?php

namespace App\Service\Upload;

use App\Entity\UploadSession;
use App\Infrastructure\RedisChunkTracker;
use App\Service\Storage\FileStorageInterface;

class ChunkReceiver
{
    public function __construct(
        private FileStorageInterface $storage,
        private MagicNumberValidator $validator,
        private RedisChunkTracker $redis
    ) {}

    public function receive(UploadSession $session, int $index, string $bin): void
    {
        if ($index === 0) {
            if (!$this->validator->validate($bin, $session->getMimeType())) {
                throw new \RuntimeException("Bad file signature");
            }
        }

        $this->storage->storeChunk($session->getUploadId(), $index, $bin);
        $this->redis->markUploaded($session->getUploadId(), $index);
    }
}
