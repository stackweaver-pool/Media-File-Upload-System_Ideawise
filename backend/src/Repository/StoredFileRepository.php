<?php

namespace App\Repository;

use App\Entity\StoredFile;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class StoredFileRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StoredFile::class);
    }

    public function save(StoredFile $file): void
    {
        $em = $this->getEntityManager();
        $em->persist($file);
        $em->flush();
    }

    public function findByChecksum(string $checksum): ?StoredFile
    {
        return $this->findOneBy(['checksum' => $checksum]);
    }
}
