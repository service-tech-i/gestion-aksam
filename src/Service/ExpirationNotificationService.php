<?php

namespace App\Service;

use App\Entity\AlertHistory;
use App\Entity\Domain;
use App\Entity\ExpirationAlertPolicy;
use App\Entity\HostingExpiration;
use App\Entity\Notification;
use App\Entity\User;
use App\Enum\AlertTargetType;
use App\Enum\ResourceType;
use Doctrine\ORM\EntityManagerInterface;

class ExpirationNotificationService
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function checkExpirations(): int
    {
        $created = 0;

        $resourceTypes = [
            ResourceType::DOMAIN,
            ResourceType::HOSTING,
        ];

        foreach ($resourceTypes as $resourceType) {
            $policies = $this->entityManager
                ->getRepository(ExpirationAlertPolicy::class)
                ->findBy([
                    'resourceType' => $resourceType,
                    'targetType' => AlertTargetType::INDIVIDUAL,
                    'enabled' => true,
                ]);

            foreach ($policies as $policy) {
                $created += $this->processPolicy($policy);
            }
        }

        return $created;
    }

    private function processPolicy(ExpirationAlertPolicy $policy): int
    {
        $created = 0;

        $resourceType = $policy->getResourceType();

        $entityClass = match ($resourceType) {
            ResourceType::DOMAIN => Domain::class,
            ResourceType::HOSTING => HostingExpiration::class,
            default => null,
        };

        if ($entityClass === null) {
            return 0;
        }

        $resource = $this->entityManager
            ->getRepository($entityClass)
            ->find($policy->getTargetId());

        if ($resource === null) {
            return 0;
        }

        $user = $policy->getUser();

        if (!$user instanceof User) {
            return 0;
        }

        $timezone = new \DateTimeZone($policy->getTimezone());
        $now = new \DateTimeImmutable('now', $timezone);

        $expirationDate = $resource->getExpirationDate();

        foreach ($policy->getDays() as $alertDay) {
            $daysBefore = $alertDay->getDaysBefore();

            $alertDate = $expirationDate
                ->setTimezone($timezone)
                ->setTime(0, 0)
                ->modify("-{$daysBefore} days");

            $notificationTime = $policy->getNotificationTime();

            $scheduledFor = $alertDate->setTime(
                (int) $notificationTime->format('H'),
                (int) $notificationTime->format('i'),
                0
            );

            // Do not create an alert before its scheduled time.
            if ($now->format('Y-m-d') !== $alertDate->format('Y-m-d')
                || $now < $scheduledFor
            ) {
                continue;
            }

            // Do not create alerts after the expiration date.
            if ($now->format('Y-m-d') > $expirationDate->format('Y-m-d')) {
                continue;
            }

            $existingAlert = $this->entityManager
                ->getRepository(AlertHistory::class)
                ->findOneBy([
                    'resourceType' => $resourceType,
                    'resourceId' => $resource->getId(),
                    'expirationDate' => $expirationDate,
                    'daysBefore' => $daysBefore,
                    'channel' => 'IN_APP',
                ]);

            if ($existingAlert !== null) {
                continue;
            }

            $notification = new Notification();
            $notification->setTitle(
                $resourceType->value . ' expiration alert'
            );
            $notification->setMessage(sprintf(
                '%s expires on %s. There are %d days remaining.',
                $resource->getName(),
                $expirationDate->format('Y-m-d'),
                $daysBefore
            ));
            $notification->setType(
                $daysBefore <= 7 ? 'DANGER' : 'WARNING'
            );
            $notification->setUser($user);

            $history = new AlertHistory();
            $history->setResourceType($resourceType);
            $history->setResourceId($resource->getId());
            $history->setExpirationDate($expirationDate);
            $history->setDaysBefore($daysBefore);
            $history->setChannel('IN_APP');
            $history->setScheduledFor($scheduledFor);
            $history->setSentAt($now);
            $history->setStatus('SENT');

            $this->entityManager->persist($notification);
            $this->entityManager->persist($history);

            $this->entityManager->flush();

            $created++;
        }

        return $created;
    }
}