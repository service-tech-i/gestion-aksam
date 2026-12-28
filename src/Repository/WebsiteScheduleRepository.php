<?php

namespace App\Repository;
use App\Entity\WebsiteSchedule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
/** @extends ServiceEntityRepository<WebsiteSchedule> */
class WebsiteScheduleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, WebsiteSchedule::class); }
}
