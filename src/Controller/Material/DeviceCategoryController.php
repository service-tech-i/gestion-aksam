<?php

namespace App\Controller\Material;

use App\Entity\DeviceCategory;
use App\Form\DeviceCategoryType;
use App\Repository\DeviceCategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materials/categories', name: 'app_device_category_')]
class DeviceCategoryController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(
        DeviceCategoryRepository $repository
    ): Response {
        return $this->render('material/device_category/index.html.twig', [
            'categories' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'new')]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $category = new DeviceCategory();

        $form = $this->createForm(DeviceCategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Catégorie ajoutée.');

            return $this->redirectToRoute('app_device_category_index');
        }

        return $this->render('material/device_category/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter une catégorie',
        ]);
    }

    #[Route('/{id}/edit', name: 'edit')]
    public function edit(
        DeviceCategory $category,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(DeviceCategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Catégorie modifiée.');

            return $this->redirectToRoute('app_device_category_index');
        }

        return $this->render('material/device_category/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier une catégorie',
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        DeviceCategory $category,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_category_' . $category->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        if (!$category->getDevices()->isEmpty()) {
            $this->addFlash(
                'danger',
                'Impossible de supprimer une catégorie utilisée par des équipements.'
            );
        } else {
            $em->remove($category);
            $em->flush();

            $this->addFlash('success', 'Catégorie supprimée.');
        }

        return $this->redirectToRoute('app_device_category_index');
    }
}
