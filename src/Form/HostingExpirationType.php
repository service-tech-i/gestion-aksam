<?php

namespace App\Form;

use App\Entity\HostingExpiration;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HostingExpirationType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Hosting name',
                'attr' => [
                    'placeholder' => 'exemple.com',
                ],
            ])
            ->add('plan', TextType::class, [
                'label' => 'Hosting plan',
                'attr' => [
                    'placeholder' => 'Namecheap Sellar plus',
                ],
            ])
            ->add('expirationDate', DateType::class, [
                'label' => 'Expiration date',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Notes',
                'required' => false,
                'attr' => ['rows' => 4],
            ]);
    }

    public function configureOptions(
        OptionsResolver $resolver
    ): void {
        $resolver->setDefaults([
            'data_class' => HostingExpiration::class,
        ]);
    }
}
