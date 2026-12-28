<?php

namespace App\Controller\Telecom;

use App\Entity\TelecomOperator;
use App\Form\TelecomOperatorType;
use App\Repository\TelecomOperatorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/telecom/operator')]
final class TelecomOperatorController extends AbstractController
{
    #[Route(name: 'app_telecom_operator_index', methods: ['GET'])]
    public function index(TelecomOperatorRepository $telecomOperatorRepository): Response
    {
        return $this->render('telecom/telecom_operator/index.html.twig', [
            'telecom_operators' => $telecomOperatorRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_telecom_operator_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $telecomOperator = new TelecomOperator();
        $form = $this->createForm(TelecomOperatorType::class, $telecomOperator);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($telecomOperator);
            $entityManager->flush();

            return $this->redirectToRoute('app_telecom_operator_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('telecom/telecom_operator/new.html.twig', [
            'telecom_operator' => $telecomOperator,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_telecom_operator_show', methods: ['GET'])]
    public function show(TelecomOperator $telecomOperator): Response
    {
        return $this->render('telecom/telecom_operator/show.html.twig', [
            'telecom_operator' => $telecomOperator,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_telecom_operator_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TelecomOperator $telecomOperator, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TelecomOperatorType::class, $telecomOperator);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_telecom_operator_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('telecom/telecom_operator/edit.html.twig', [
            'telecom_operator' => $telecomOperator,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_telecom_operator_delete', methods: ['POST'])]
    public function delete(Request $request, TelecomOperator $telecomOperator, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$telecomOperator->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($telecomOperator);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_telecom_operator_index', [], Response::HTTP_SEE_OTHER);
    }
}
