<?php

namespace App\Repository;
use App\Entity\HostingExpiration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
/** @extends ServiceEntityRepository<HostingExpiration> */
class HostingExpirationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, HostingExpiration::class); }
}
