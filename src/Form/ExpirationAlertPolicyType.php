<?php

namespace App\Form;

use App\Entity\ExpirationAlertPolicy;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExpirationAlertPolicyType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('enabled', CheckboxType::class, [
                'label' => 'Enable notifications',
                'required' => false,
            ])

            ->add('notificationTime', TimeType::class, [
                'label' => 'Notification time',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])

            ->add('timezone', TextType::class, [
                'label' => 'Timezone',
            ])

            ->add('days', CollectionType::class, [
                'entry_type' => ExpirationAlertDayType::class,
                'entry_options' => [
                    'label' => false,
                ],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
                'label' => 'Expiration alert delays',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExpirationAlertPolicy::class,
        ]);
    }
}
