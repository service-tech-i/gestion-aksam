<?php

namespace App\Repository;
use App\Entity\ExpirationAlertDay;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
/** @extends ServiceEntityRepository<ExpirationAlertDay> */
class ExpirationAlertDayRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, ExpirationAlertDay::class); }
}
