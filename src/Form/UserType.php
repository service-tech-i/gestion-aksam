<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'required' => $options['require_password'],
                'label' => 'Mot de passe',
                'constraints' => $options['require_password']
                    ? [new NotBlank(message: 'Le mot de passe est obligatoire.')]
                    : [],
            ])
           ->add('roles', ChoiceType::class, [
    'label' => 'Rôle',
    'mapped' => false,
    'choices' => [
        'Utilisateur normal' => 'ROLE_USER',
        'Administrateur' => 'ROLE_ADMIN',
    ],
    'expanded' => false,
    'multiple' => false,
])
            ->add('isActive', ChoiceType::class, [
                'label' => 'État du compte',
                'choices' => [
                    'Actif' => true,
                    'Désactivé' => false,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'require_password' => true,
        ]);
    }
}