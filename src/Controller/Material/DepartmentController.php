<?php

namespace App\Controller\Material;

use App\Entity\Department;
use App\Repository\DepartmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materials/departments', name: 'app_department_')]
class DepartmentController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(DepartmentRepository $repository): Response
    {
        return $this->render('material/department/index.html.twig', [
            'departments' => $repository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $department = new Department();
        $form = $this->createFormBuilder($department)
            ->add('name', TextType::class)
            ->getForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($department);
            $em->flush();

            $this->addFlash('success', 'Département ajouté avec succès.');

            return $this->redirectToRoute('app_department_index');
        }

        return $this->render('material/department/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un département',
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Department $department,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createFormBuilder($department)
            ->add('name', TextType::class)
            ->getForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Département modifié avec succès.');

            return $this->redirectToRoute('app_department_index');
        }

        return $this->render('material/department/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier le département',
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        Department $department,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_department_'.$department->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        if (
            !$department->getEmployees()->isEmpty()
            || !$department->getDevices()->isEmpty()
        ) {
            $this->addFlash(
                'danger',
                'Impossible de supprimer ce département : il contient des employés ou des matériels.'
            );

            return $this->redirectToRoute('app_department_index');
        }

        $em->remove($department);
        $em->flush();

        $this->addFlash('success', 'Département supprimé.');

        return $this->redirectToRoute('app_department_index');
    }
}
