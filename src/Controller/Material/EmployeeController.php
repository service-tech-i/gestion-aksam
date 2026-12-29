<?php

namespace App\Controller\Material;

use App\Entity\Employee;
use App\Form\EmployeeType;
use App\Repository\EmployeeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materials/employees', name: 'app_employee_')]
class EmployeeController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(EmployeeRepository $repository): Response
    {
        return $this->render('material/employee/index.html.twig', [
            'employees' => $repository->findBy([], ['lastName' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $employee = new Employee();

        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($employee);
            $em->flush();

            $this->addFlash('success', 'Employé ajouté avec succès.');

            return $this->redirectToRoute('app_employee_index');
        }

        return $this->render('material/employee/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un employé',
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Employee $employee,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Employé modifié avec succès.');

            return $this->redirectToRoute('app_employee_index');
        }

        return $this->render('material/employee/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier un employé',
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        Employee $employee,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_employee_'.$employee->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        if (!$employee->getDevices()->isEmpty()) {
            $this->addFlash(
                'danger',
                'Impossible de supprimer cet employé : des matériels lui sont affectés.'
            );

            return $this->redirectToRoute('app_employee_index');
        }

        $em->remove($employee);
        $em->flush();

        $this->addFlash('success', 'Employé supprimé.');

        return $this->redirectToRoute('app_employee_index');
    }
}
