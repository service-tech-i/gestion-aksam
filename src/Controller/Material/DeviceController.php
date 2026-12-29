<?php

namespace App\Controller\Material;

use App\Entity\Device;
use App\Form\DeviceType;
use App\Repository\DeviceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materials/devices', name: 'app_device_')]
class DeviceController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(DeviceRepository $repository): Response
    {
        return $this->render('material/device/index.html.twig', [
            'devices' => $repository->findBy([], ['assetReference' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $device = new Device();

        $form = $this->createForm(DeviceType::class, $device);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($device);
            $em->flush();

            $this->addFlash('success', 'Matériel ajouté avec succès.');

            return $this->redirectToRoute('app_device_index');
        }

        return $this->render('material/device/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un matériel',
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Device $device,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(DeviceType::class, $device);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Matériel modifié avec succès.');

            return $this->redirectToRoute('app_device_index');
        }

        return $this->render('material/device/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier le matériel',
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        Device $device,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_device_'.$device->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        $em->remove($device);
        $em->flush();

        $this->addFlash('success', 'Matériel supprimé.');

        return $this->redirectToRoute('app_device_index');
    }
}
