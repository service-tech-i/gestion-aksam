<?php

namespace App\Controller\Alert;

use App\Entity\ExpirationAlertPolicy;
use App\Entity\Domain;
use App\Entity\HostingExpiration;
use App\Entity\User;
use App\Enum\AlertTargetType;
use App\Enum\ResourceType;
use App\Form\ExpirationAlertPolicyType;
use App\Repository\DomainRepository;
use App\Repository\ExpirationAlertPolicyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Route('/alerts')]
class ExpirationAlertController extends AbstractController
{
    #[Route(
        '/setup/domain',
        name: 'app_alert_domain_select',
        methods: ['GET']
    )]
    public function selectDomain(
        Request $request,
        DomainRepository $domainRepository
    ): Response {
        $domainId = $request->query->getInt('domain_id');

        if ($domainId > 0) {
            $domain = $domainRepository->find($domainId);

            if (!$domain) {
                throw $this->createNotFoundException('Domain not found.');
            }

            return $this->redirectToRoute('app_alert_setup', [
                'type' => 'DOMAIN',
                'id' => $domainId,
            ]);
        }

        return $this->render('alert/select_domain.html.twig', [
            'domains' => $domainRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route(
        '/setup/{type}/{id}',
        name: 'app_alert_setup',
        methods: ['GET', 'POST']
    )]
    public function setup(
        string $type,
        int $id,
        Request $request,
        ExpirationAlertPolicyRepository $policyRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Identify the resource
        $resourceType = ResourceType::tryFrom(strtoupper($type));

        if (!in_array($resourceType, [
            ResourceType::DOMAIN,
            ResourceType::HOSTING,
        ], true)) {
            throw new NotFoundHttpException('Invalid resource type.');
        }

        // Check that the resource exists
        if ($resourceType === ResourceType::DOMAIN) {
            $resource = $entityManager
                ->getRepository(Domain::class)
                ->find($id);
        } else {
            $resource = $entityManager
                ->getRepository(HostingExpiration::class)
                ->find($id);
        }

        if (!$resource) {
            throw $this->createNotFoundException(
                'Resource not found.'
            );
        }

        // Find existing individual policy
        $policy = $policyRepository->findOneBy([
            'resourceType' => $resourceType,
            'targetType' => AlertTargetType::INDIVIDUAL,
            'targetId' => $id,
        ]);

        // Create policy if it does not exist
        if (!$policy) {
            $policy = new ExpirationAlertPolicy();

            $policy->setResourceType($resourceType);
            $policy->setTargetType(AlertTargetType::INDIVIDUAL);
            $policy->setTargetId($id);

            if ($this->getUser() instanceof User) {
                $policy->setUser($this->getUser());
            }
        }

        $form = $this->createForm(
            ExpirationAlertPolicyType::class,
            $policy
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Prevent duplicate notification delays
            $selectedDays = [];

            foreach ($policy->getDays() as $day) {
                $value = $day->getDaysBefore();

                if (in_array($value, $selectedDays, true)) {
                    $form->get('days')->addError(
                        new FormError(
                            'You cannot add the same delay twice.'
                        )
                    );
                    break;
                }

                $selectedDays[] = $value;
            }

            if (count($form->get('days')->getErrors(true)) === 0) {
                $entityManager->persist($policy);
                $entityManager->flush();

                $this->addFlash(
                    'success',
                    'Notification settings saved successfully.'
                );

                return $this->redirectToRoute(
                    'app_alert_setup',
                    [
                        'type' => $type,
                        'id' => $id,
                    ]
                );
            }
        }

        return $this->render('alert/setup.html.twig', [
            'form' => $form->createView(),
            'resource' => $resource,
            'resourceType' => $resourceType->value,
        ]);
    }
}
