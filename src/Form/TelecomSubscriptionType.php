<?php

namespace App\Form;

use App\Entity\TelecomSubscription;
use App\Entity\TelecomOperator;
use App\Enum\SubscriptionType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TelecomSubscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de l’abonnement',
            ])
            ->add('type', EnumType::class, [
                'class' => SubscriptionType::class,
                'label' => 'Type d’abonnement',
                'choice_label' => fn (SubscriptionType $choice) => $choice->value,
            ])
            ->add('operator', EntityType::class, [
                'class' => TelecomOperator::class,
                'choice_label' => 'name',
                'label' => 'Opérateur',
                'placeholder' => 'Choisir un opérateur',
                'required' => false,
            ])
            ->add('reference', TextType::class, [
                'label' => 'Référence',
                'required' => false,
            ])
            ->add('phoneNumber', TextType::class, [
                'label' => 'Numéro de téléphone',
                'required' => false,
            ])
            ->add('startDate', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('expirationDate', DateType::class, [
                'label' => 'Date d’expiration',
                'widget' => 'single_text',
            ])
            ->add('price', MoneyType::class, [
                'label' => 'Prix',
                'currency' => 'MAD',
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Actif' => 'ACTIVE',
                    'Suspendu' => 'SUSPENDED',
                    'Résilié' => 'CANCELLED',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TelecomSubscription::class,
        ]);
    }
}
