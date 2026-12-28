<?php

namespace App\Repository;
use App\Entity\TelecomSubscription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
/** @extends ServiceEntityRepository<TelecomSubscription> */
class TelecomSubscriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, TelecomSubscription::class); }
}
