<?php

namespace App\Controller\Telecom;

use App\Entity\TelecomSubscription;
use App\Form\TelecomSubscriptionType;
use App\Repository\TelecomSubscriptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/telecom/subscriptions', name: 'app_telecom_subscription_')]
final class TelecomSubscriptionController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(TelecomSubscriptionRepository $repository): Response
    {
        return $this->render('telecom/telecom_sub/index.html.twig', [
            'subscriptions' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $subscription = new TelecomSubscription();

        $form = $this->createForm(TelecomSubscriptionType::class, $subscription);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($subscription);
            $entityManager->flush();

            $this->addFlash('success', 'Abonnement ajouté avec succès.');

            return $this->redirectToRoute('app_telecom_subscription_index');
        }

        return $this->render('telecom/telecom_sub/new.html.twig', [
            'subscription' => $subscription,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(TelecomSubscription $subscription): Response
    {
        return $this->render('telecom/telecom_sub/show.html.twig', [
            'subscription' => $subscription,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        TelecomSubscription $subscription,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(TelecomSubscriptionType::class, $subscription);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Abonnement modifié avec succès.');

            return $this->redirectToRoute('app_telecom_subscription_index');
        }

        return $this->render('telecom/telecom_sub/edit.html.twig', [
            'subscription' => $subscription,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(
        Request $request,
        TelecomSubscription $subscription,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete'.$subscription->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $entityManager->remove($subscription);
            $entityManager->flush();

            $this->addFlash('success', 'Abonnement supprimé avec succès.');
        }

        return $this->redirectToRoute('app_telecom_subscription_index');
    }
}
