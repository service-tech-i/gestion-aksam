<?php

namespace App\Form;

use App\Entity\WebsiteSchedule;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WebsiteScheduleType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('daysOfWeek', ChoiceType::class, [
                'label' => 'Jours de test',
                'choices' => [
                    'Lundi' => 'MON',
                    'Mardi' => 'TUE',
                    'Mercredi' => 'WED',
                    'Jeudi' => 'THU',
                    'Vendredi' => 'FRI',
                    'Samedi' => 'SAT',
                    'Dimanche' => 'SUN',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('checkTime', TimeType::class, [
                'label' => 'Heure du test',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('timezone', TimezoneType::class, [
                'label' => 'Fuseau horaire',
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Activer cet horaire',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WebsiteSchedule::class,
        ]);
    }
}
