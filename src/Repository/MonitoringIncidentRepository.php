<?php

namespace App\Repository;
use App\Entity\MonitoringIncident;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
/** @extends ServiceEntityRepository<MonitoringIncident> */
class MonitoringIncidentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, MonitoringIncident::class); }
}
