<?php

namespace App\Form;

use App\Entity\User;
use App\Enum\Roles;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Validator\Constraints as Assert;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', TextType::class, [
                'label' => 'Email *',
                'attr' => [
                    'placeholder' => 'Entrez votre adresse email',
                ],
            ])
            ->add('fullname', TextType::class, [
                'label' => 'Nom complet *',
                'attr' => [
                    'placeholder' => 'Entrez votre nom complet',
                ],
            ])
            ->add('position', TextType::class, [
                'label' => 'Poste *',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Entrez votre poste',
                ],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Veuillez entrer le poste (la fonction) occupé.',
                    ]),
                    new Assert\Length([
                        'max' => 100,
                        'maxMessage' => 'Le poste ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('roles',ChoiceType::class, [
                'label' => 'Rôles *',
                'choices' => [
                    Roles::ROLE_RECEPTIONIST->label() => Roles::ROLE_RECEPTIONIST->value,
                    Roles::ROLE_MANAGER->label() => Roles::ROLE_MANAGER->value,
                    Roles::ROLE_DIRECTOR->label() => Roles::ROLE_DIRECTOR->value,
                    Roles::ROLE_ADVISOR->label() => Roles::ROLE_ADVISOR->value,
                    Roles::ROLE_ADMIN->label() => Roles::ROLE_ADMIN->value,
                ],
                'attr' => [
                    'class' => 'roles-select d-flex gap-3',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('plainPassword', TextType::class, [
                'label' => 'Mot de passe *',
                'mapped' => false,
                'disabled' => true,
                'attr' => [
                    'autocomplete' => 'new-password',
                    'value' => 'after@2025',
                ],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Veuillez entrer un mot de passe.',
                    ]),
                    new Assert\Length([
                        'min' => 6,
                        'minMessage' => 'Votre mot de passe doit contenir au moins {{ limit }} caractères.',
                        // max length allowed by Symfony for security reasons
                        'max' => 4096,
                    ]),
                    new Assert\Regex([
                        'pattern' => '/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{6,30}$/',
                        'message' => 'Le mot de passe doit contenir au moins une lettre, un chiffre et un caractère spécial (@$!%*#?&).',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
