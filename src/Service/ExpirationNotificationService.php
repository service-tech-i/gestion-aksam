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
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ExpirationNotificationService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private MailerInterface $mailer,
        #[Autowire('%env(MAILER_FROM)%')]
        private string $fromEmail
    ) {
    }

    public function checkExpirations(): int
    {
        $created = 0;

        foreach ([ResourceType::DOMAIN, ResourceType::HOSTING] as $type) {
            $policies = $this->entityManager
                ->getRepository(ExpirationAlertPolicy::class)
                ->findBy([
                    'resourceType' => $type,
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
        $entityClass = match ($policy->getResourceType()) {
            ResourceType::DOMAIN => Domain::class,
            ResourceType::HOSTING => HostingExpiration::class,
            default => null,
        };

        if ($entityClass === null || $policy->getTargetId() === null) {
            return 0;
        }

        $resource = $this->entityManager
            ->getRepository($entityClass)
            ->find($policy->getTargetId());

        $user = $policy->getUser();

        if ($resource === null || !$user instanceof User) {
            return 0;
        }

        if (!filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL)) {
            return 0;
        }

        try {
            $timezone = new \DateTimeZone($policy->getTimezone());
        } catch (\Exception) {
            return 0;
        }

        $now = new \DateTimeImmutable('now', $timezone);

        $expirationDate = \DateTimeImmutable::createFromInterface(
            $resource->getExpirationDate()
        );

        // Use the expiration calendar date in the policy timezone.
        $expirationDay = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $expirationDate->format('Y-m-d'),
            $timezone
        );

        if (!$expirationDay) {
            return 0;
        }

        $created = 0;

        foreach ($policy->getDays() as $alertDay) {
            $daysBefore = $alertDay->getDaysBefore();

            $alertDate = $expirationDay->modify("-{$daysBefore} days");

            // Only send on the configured alert date.
            if ($now->format('Y-m-d') !== $alertDate->format('Y-m-d')) {
                continue;
            }

            $configuredTime = $policy->getNotificationTime();

            $scheduledFor = $alertDate->setTime(
                (int) $configuredTime->format('H'),
                (int) $configuredTime->format('i')
            );

            // Wait until the configured notification time.
            if ($now < $scheduledFor) {
                continue;
            }

            $historyRepository = $this->entityManager
                ->getRepository(AlertHistory::class);

            $history = $historyRepository->findOneBy([
                'resourceType' => $policy->getResourceType(),
                'resourceId' => $resource->getId(),
                'expirationDate' => $expirationDay,
                'daysBefore' => $daysBefore,
                'channel' => 'EMAIL',
            ]);

            // A successfully sent email must never be sent again.
            if ($history !== null && $history->getStatus() === 'SENT') {
                continue;
            }

            if ($history === null) {
                $history = new AlertHistory();
                $history
                    ->setResourceType($policy->getResourceType())
                    ->setResourceId($resource->getId())
                    ->setExpirationDate($expirationDay)
                    ->setDaysBefore($daysBefore)
                    ->setChannel('EMAIL')
                    ->setScheduledFor($scheduledFor);
            }

            // Save PENDING before attempting delivery.
            $history->setStatus('PENDING');
            $history->setErrorMessage(null);

            $this->entityManager->persist($history);
            $this->entityManager->flush();

            $title = $policy->getResourceType()->value . ' expiration alert';

            $resourceName = htmlspecialchars(
                $resource->getName(),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );

            $expirationText = $expirationDay->format('d/m/Y');

            $subject = sprintf(
                '%s - expiration in %d days',
                $policy->getResourceType()->value,
                $daysBefore
            );

            $html = sprintf(
                '<h2>Expiration alert</h2>
                <p>Hello,</p>
                <p>Your resource <strong>%s</strong> will expire on
                <strong>%s</strong>.</p>
                <p>Time remaining: <strong>%d day(s)</strong>.</p>
                <p>Please take the necessary steps to renew it.</p>',
                $resourceName,
                $expirationText,
                $daysBefore
            );

            try {
                $email = (new Email())
                    ->from($this->fromEmail)
                    ->to($user->getEmail())
                    ->subject($subject)
                    ->html($html);

                $this->mailer->send($email);

                $notification = new Notification();
                $notification
                    ->setTitle($title)
                    ->setMessage(sprintf(
                        '%s expires on %s. Alert: %d day(s) before expiration.',
                        $resource->getName(),
                        $expirationText,
                        $daysBefore
                    ))
                    ->setType($daysBefore <= 7 ? 'DANGER' : 'WARNING')
                    ->setUser($user);

                $history
                    ->setStatus('SENT')
                    ->setSentAt(new \DateTimeImmutable('now', $timezone))
                    ->setErrorMessage(null);

                $this->entityManager->persist($notification);
                $this->entityManager->persist($history);
                $this->entityManager->flush();

                $created++;
            } catch (\Throwable $exception) {
                $history
                    ->setStatus('FAILED')
                    ->setErrorMessage(
                        mb_substr($exception->getMessage(), 0, 10000)
                    );

                $this->entityManager->persist($history);
                $this->entityManager->flush();
            }
        }

        return $created;
    }
}