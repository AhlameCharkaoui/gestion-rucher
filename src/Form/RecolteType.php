<?php

namespace App\Form;

use App\Entity\Recolte;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire d'ajout d'une récolte (sujet 8.6) : une date et un poids en grammes.
 * La ruche n'est PAS un champ : c'est le contrôleur qui la choisit.
 */
class RecolteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'label' => 'Date de la récolte',
                'widget' => 'single_text',      // un seul champ = le calendrier (datepicker) du navigateur
                'input' => 'datetime_immutable',
            ])
            ->add('poids', IntegerType::class, [
                'label' => 'Poids (en grammes)',
                'attr' => ['min' => 1, 'placeholder' => 'ex : 2500'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recolte::class,
        ]);
    }
}
