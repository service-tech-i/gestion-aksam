<?php

namespace App\Service;

use App\Entity\WebsiteCheck;
use App\Repository\WebsiteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class WebsiteMonitoringService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private WebsiteRepository $websiteRepository,
        private EntityManagerInterface $em
    ) {
    }

    public function runDueChecks(): int
    {
        $nowUtc = new \DateTimeImmutable(
            'now',
            new \DateTimeZone('UTC')
        );

        // On normalise à la minute pour éviter les doublons.
        $checkMinute = $nowUtc->setTime(
            (int) $nowUtc->format('H'),
            (int) $nowUtc->format('i'),
            0
        );

        $total = 0;

        foreach ($this->websiteRepository->findAll() as $website) {
            if (!$website->isActive()) {
                continue;
            }

            foreach ($website->getSchedules() as $schedule) {
                if (!$schedule->isActive()) {
                    continue;
                }

                $timezone = new \DateTimeZone($schedule->getTimezone());
                $localNow = $nowUtc->setTimezone($timezone);

                $day = strtoupper($localNow->format('D'));
                $time = $localNow->format('H:i');

                if (!in_array($day, $schedule->getDaysOfWeek(), true)) {
                    continue;
                }

                if ($time !== $schedule->getCheckTime()->format('H:i')) {
                    continue;
                }

                $existing = $this->em
                    ->getRepository(WebsiteCheck::class)
                    ->findOneBy([
                        'schedule' => $schedule,
                        'checkedAt' => $checkMinute,
                    ]);

                if ($existing) {
                    continue;
                }

                $check = new WebsiteCheck();
                $check->setWebsite($website);
                $check->setSchedule($schedule);
                $check->setCheckedAt($checkMinute);

                $start = microtime(true);

                try {
                    $response = $this->httpClient->request(
                        'GET',
                        $website->getUrl(),
                        [
                            'timeout' => 10,
                            'max_redirects' => 5,
                            'headers' => [
                                'User-Agent' => 'IT-Gestion/1.0',
                            ],
                        ]
                    );

                    $statusCode = $response->getStatusCode();

                    $responseTime = (int) round(
                        (microtime(true) - $start) * 1000
                    );

                    $check->setHttpStatusCode($statusCode);
                    $check->setResponseTime($responseTime);

                    $available = $statusCode === 200 && $statusCode < 400;

                    $check->setIsAvailable($available);

                    if (!$available) {
                        $check->setErrorMessage(
                            'HTTP status: ' . $statusCode
                        );
                    }
                } catch (TransportExceptionInterface $e) {
                    $check->setIsAvailable(false);
                    $check->setResponseTime(
                        (int) round((microtime(true) - $start) * 1000)
                    );
                    $check->setErrorMessage($e->getMessage());
                }

                $this->em->persist($check);
                $total++;
            }
        }

        $this->em->flush();

        return $total;
    }
}
