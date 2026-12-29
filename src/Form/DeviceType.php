<?php

namespace App\Form;

use App\Entity\Device;
use App\Entity\DeviceCategory;
use App\Entity\Employee;
use App\Entity\Department;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DeviceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('assetReference', TextType::class, [
                'label' => 'Référence du matériel',
                'attr' => [
                    'placeholder' => 'Ex: PC-001',
                ],
            ])
            ->add('model', TextType::class, [
                'label' => 'Modèle',
                'required' => false,
            ])
            ->add('serialNumber', TextType::class, [
                'label' => 'Numéro de série',
                'required' => false,
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Disponible' => 'AVAILABLE',
                    'Affecté' => 'ASSIGNED',
                    'En réparation' => 'IN_REPAIR',
                ],
            ])
            ->add('category', EntityType::class, [
                'class' => DeviceCategory::class,
                'choice_label' => 'name',
                'label' => 'Catégorie',
                'placeholder' => 'Choisir une catégorie',
            ])
            ->add('employee', EntityType::class, [
                'class' => Employee::class,
                'choice_label' => fn (Employee $employee) =>
                    $employee->getFirstName().' '.$employee->getLastName(),
                'label' => 'Employé affecté',
                'placeholder' => 'Aucun employé',
                'required' => false,
            ])
            ->add('department', EntityType::class, [
                'class' => Department::class,
                'choice_label' => 'name',
                'label' => 'Département',
                'placeholder' => 'Aucun département',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Device::class,
        ]);
    }
}
