<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\ExpirationAlertDay;

class ExpirationAlertDayType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder->add('daysBefore', IntegerType::class, [
            'label' => 'Days before expiration',
            'attr' => [
                'min' => 0,
                'placeholder' => 'Example: 30',
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExpirationAlertDay::class,
        ]);
    }
}
