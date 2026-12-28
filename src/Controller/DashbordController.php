<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\DomainRepository;
use App\Repository\HostingExpirationRepository;
use App\Repository\WebsiteRepository;
use App\Repository\DeviceRepository;
use App\Repository\EmployeeRepository;
use App\Repository\TelecomSubscriptionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashbordController extends AbstractController
{
    #[Route('/dashbord', name: 'app_dashbord')]
    public function index(
        DomainRepository $domainRepository,
        HostingExpirationRepository $hostingRepository,
        WebsiteRepository $websiteRepository,
        DeviceRepository $deviceRepository,
        EmployeeRepository $employeeRepository,
        TelecomSubscriptionRepository $subscriptionRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');

        return $this->render('dashbord/index.html.twig', [
            'totalDomains' => $domainRepository->count([]),
            'totalHosting' => $hostingRepository->count([]),
            'totalWebsites' => $websiteRepository->count([]),
            'totalDevices' => $deviceRepository->count([]),
            'totalEmployees' => $employeeRepository->count([]),
            'totalSubscriptions' => $subscriptionRepository->count([]),
        ]);
    }
}
