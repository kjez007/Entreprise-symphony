<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LoginType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEmployee = $options['is_employee'] ?? false;
        
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre adresse email'
                ]
            ]);

        if ($isEmployee) {
            $builder
                ->add('superior', ChoiceType::class, [
                    'label' => 'Supérieur',
                    'placeholder' => 'Choisissez votre supérieur',
                    'attr' => [
                        'class' => 'form-control'
                    ]
                ])
                ->add('profession', ChoiceType::class, [
                    'label' => 'Profession',
                    'placeholder' => 'Choisissez votre profession',
                    'attr' => [
                        'class' => 'form-control'
                    ]
                ]);
        }

        $builder
            ->add('password', PasswordType::class, [
                'label' => $isEmployee ? 'Mot de passe' : 'Mot de passe entreprise',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => $isEmployee ? 'Entrez votre mot de passe' : 'Entrez le mot de passe entreprise'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'is_employee' => false,
            'csrf_protection' => false,
        ]);
    }
}
