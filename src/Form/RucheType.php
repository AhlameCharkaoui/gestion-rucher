<?php

namespace App\Form;

use App\Entity\Ruche;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire d'ajout d'une ruche (sujet 8.2) : nom + position.
 * L'apiculteur n'est PAS un champ du formulaire : c'est le contrôleur qui met
 * l'apiculteur connecté, pour qu'on ne puisse pas créer une ruche chez quelqu'un d'autre.
 */
class RucheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la ruche',
            ])
            ->add('latitude', NumberType::class, [
                'label' => 'Latitude',
                'html5' => true,
                'scale' => 6,
                'attr' => ['step' => 'any', 'placeholder' => 'ex : 48.8566'],
            ])
            ->add('longitude', NumberType::class, [
                'label' => 'Longitude',
                'html5' => true,
                'scale' => 6,
                'attr' => ['step' => 'any', 'placeholder' => 'ex : 2.3522'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ruche::class,
        ]);
    }
}
