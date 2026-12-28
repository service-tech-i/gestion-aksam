<?php

namespace App\Controller\Cloud;

use App\Entity\HostingExpiration;
use App\Form\HostingExpirationType;
use App\Repository\HostingExpirationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cloud/hosting')]
class HostingController extends AbstractController
{
    #[Route('/', name: 'app_hosting_index', methods: ['GET'])]
    public function index(
        HostingExpirationRepository $repository
    ): Response {
        $hostings = $repository->findBy([], [
            'expirationDate' => 'ASC',
        ]);

    

        $today = new \DateTimeImmutable('today');
        $hostingRows = [];

        foreach ($hostings as $hosting) {
            $days = (int) $today
                ->diff($hosting->getExpirationDate())
                ->format('%r%a');

            $status = match (true) {
                $days < 0 => 'Expired',
                $days <= 30 => 'Expiring Soon',
                default => 'Active',
            };

            $hostingRows[] = [
                'hosting' => $hosting,
                'daysRemaining' => $days,
                'status' => $status,
            ];
        }

        return $this->render('cloud/hosting/index.html.twig', [
            'hostingRows' => $hostingRows,
        ]);
    }

    #[Route('/new', name: 'app_hosting_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $hosting = new HostingExpiration();

        $form = $this->createForm(HostingExpirationType::class, $hosting);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($hosting);
            $em->flush();

            $this->addFlash('success', 'Hosting created successfully.');

            return $this->redirectToRoute('app_hosting_index');
        }

        return $this->render('cloud/hosting/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_hosting_edit', methods: ['GET', 'POST'])]
    public function edit(
        HostingExpiration $hosting,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(HostingExpirationType::class, $hosting);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Hosting updated successfully.');

            return $this->redirectToRoute('app_hosting_index');
        }

        return $this->render('cloud/hosting/edit.html.twig', [
            'form' => $form,
            'hosting' => $hosting,
        ]);
    }

    #[Route('/{id}', name: 'app_hosting_delete', methods: ['POST'])]
    public function delete(
        HostingExpiration $hosting,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete_hosting_' . $hosting->getId(),
            $request->request->get('_token')
        )) {
            $em->remove($hosting);
            $em->flush();

            $this->addFlash('success', 'Hosting deleted successfully.');
        }

        return $this->redirectToRoute('app_hosting_index');
    }

    #[Route('/{id}', name: 'app_hosting_show', methods: ['GET'])]
    public function show(HostingExpiration $hosting): Response
{
    return $this->render('cloud/hosting/show.html.twig', [
        'hosting' => $hosting,
        'domains' => $hosting->getDomains(),
    ]);
}
}
