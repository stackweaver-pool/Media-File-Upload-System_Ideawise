<?php

namespace App\Repository;

use App\Entity\UploadSession;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class UploadSessionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UploadSession::class);
    }

    public function save(UploadSession $session): void
    {
        $em = $this->getEntityManager();
        $em->persist($session);
        $em->flush();
    }

    public function findOrFail(string $id): UploadSession
    {
        $session = $this->find($id);
        if (!$session) {
            throw new \RuntimeException("Upload session not found");
        }
        return $session;
    }
}
