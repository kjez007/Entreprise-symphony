<?php

namespace App\Form;

use App\Entity\Demande;
use App\Entity\Superior;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'Type de demande',
                'choices' => [
                    'Demande de congé' => Demande::TYPE_CONGE,
                    'Permission d\'absence' => Demande::TYPE_PERMISSION_ABSENCE,
                    'Demande d\'augmentation' => Demande::TYPE_AUGMENTATION,
                    'Fin de tâches journalières' => Demande::TYPE_FIN_TACHE,
                ],
                'attr' => [
                    'class' => 'form-control',
                    'onchange' => 'updateFormFields()'
                ]
            ])
            ->add('superiors', EntityType::class, [
                'label' => 'Supérieurs concernés',
                'class' => Superior::class,
                'choice_label' => 'nom',
                'multiple' => true,
                'expanded' => true,
                'attr' => [
                    'class' => 'form-check'
                ]
            ])
            ->add('justification', TextareaType::class, [
                'label' => 'Justification (si applicable)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4,
                    'placeholder' => 'Entrez la justification de votre demande (obligatoire pour permission d\'absence)'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Demande::class,
        ]);
    }
}
