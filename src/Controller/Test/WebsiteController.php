<?php

namespace App\Controller\Test;

use App\Entity\Website;
use App\Entity\WebsiteSchedule;
use App\Form\WebsiteType;
use App\Form\WebsiteScheduleType;
use App\Repository\WebsiteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\WebsiteCheckRepository;

#[Route('/websites', name: 'app_website_')]
class WebsiteController extends AbstractController
{
    
#[Route('/', name: 'index')]
public function index(
    WebsiteRepository $repository,
    WebsiteCheckRepository $checkRepository
): Response {
    $websites = $repository->findAll();

    $latestChecks = [];

    foreach ($websites as $website) {
        foreach ($website->getSchedules() as $schedule) {
            $latestChecks[$schedule->getId()] =
                $checkRepository->findOneBy(
                    ['schedule' => $schedule],
                    ['checkedAt' => 'DESC']
                );
        }
    }

    return $this->render('website/index.html.twig', [
        'websites' => $websites,
        'latestChecks' => $latestChecks,
    ]);
}


    #[Route('/new', name: 'new')]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $website = new Website();

        $form = $this->createForm(WebsiteType::class, $website);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($website);
            $em->flush();

            return $this->redirectToRoute('app_website_index');
        }

        return $this->render('website/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit')]
    public function edit(
        Website $website,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(WebsiteType::class, $website);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_website_index');
        }

        return $this->render('website/edit.html.twig', [
            'website' => $website,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        Website $website,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_website_' . $website->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $em->remove($website);
        $em->flush();

        $this->addFlash('success', 'Site supprimé avec succès.');

        return $this->redirectToRoute('app_website_index');
    }

    #[Route('/{id}/schedule/new', name: 'schedule_new')]
    public function addSchedule(
        Website $website,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $schedule = new WebsiteSchedule();
        $website->addSchedule($schedule);

        $form = $this->createForm(
            WebsiteScheduleType::class,
            $schedule
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($schedule);
            $em->flush();

            return $this->redirectToRoute('app_website_index');
        }

        return $this->render('website/schedule.html.twig', [
            'website' => $website,
            'form' => $form,
        ]);
    }

#[Route('/schedule/{id}/edit', name: 'schedule_edit', methods: ['GET', 'POST'])]
public function editSchedule(
    WebsiteSchedule $schedule,
    Request $request,
    EntityManagerInterface $em
): Response {
    $website = $schedule->getWebsite();

    $form = $this->createForm(WebsiteScheduleType::class, $schedule);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();

        $this->addFlash('success', 'Horaire modifié avec succès.');

        return $this->redirectToRoute('app_website_index');
    }

    return $this->render('website/schedule_edit.html.twig', [
        'website' => $website,
        'schedule' => $schedule,
        'form' => $form,
    ]);
}

#[Route('/schedule/{id}/delete', name: 'schedule_delete', methods: ['POST'])]
public function deleteSchedule(
    WebsiteSchedule $schedule,
    Request $request,
    EntityManagerInterface $em
): Response {
    if ($this->isCsrfTokenValid(
        'delete_schedule_' . $schedule->getId(),
        $request->request->get('_token')
    )) {
        $em->remove($schedule);
        $em->flush();

        $this->addFlash('success', 'Horaire supprimé avec succès.');
    }

    return $this->redirectToRoute('app_website_index');
}

}
