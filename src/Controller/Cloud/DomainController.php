<?php

namespace App\Controller\Cloud;

use App\Entity\Domain;
use App\Form\DomainType;
use App\Repository\DomainRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cloud/domains')]
class DomainController extends AbstractController
{
    #[Route('/', name: 'app_domain_index', methods: ['GET'])]
    public function index(DomainRepository $repository): Response
    {
        $domains = $repository->findBy([], [
            'expirationDate' => 'ASC',
        ]);

        $today = new \DateTimeImmutable('today');
        $domainRows = [];

        foreach ($domains as $domain) {
            $daysRemaining = (int) $today
                ->diff($domain->getExpirationDate())
                ->format('%r%a');

            if ($daysRemaining < 0) {
                $status = 'Expired';
            } elseif ($daysRemaining <= 30) {
                $status = 'Expiring Soon';
            } else {
                $status = 'Active';
            }

            $domainRows[] = [
                'domain' => $domain,
                'daysRemaining' => $daysRemaining,
                'status' => $status,
            ];
        }

        return $this->render('cloud/domains/index.html.twig', [
            'domainRows' => $domainRows,
        ]);
    }

    #[Route('/new', name: 'app_domain_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $domain = new Domain();

        $form = $this->createForm(DomainType::class, $domain);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($domain);
            $em->flush();

            $this->addFlash('success', 'Domain created successfully.');

            return $this->redirectToRoute('app_domain_index');
        }

        return $this->render('cloud/domains/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_domain_edit', methods: ['GET', 'POST'])]
    public function edit(
        Domain $domain,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(DomainType::class, $domain);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Domain updated successfully.');

            return $this->redirectToRoute('app_domain_index');
        }

        return $this->render('cloud/domains/edit.html.twig', [
            'form' => $form,
            'domain' => $domain,
        ]);
    }

    #[Route('/{id}', name: 'app_domain_delete', methods: ['POST'])]
    public function delete(
        Domain $domain,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete_domain_' . $domain->getId(),
            $request->request->get('_token')
        )) {
            $em->remove($domain);
            $em->flush();

            $this->addFlash('success', 'Domain deleted successfully.');
        }

        return $this->redirectToRoute('app_domain_index');
    }
}
