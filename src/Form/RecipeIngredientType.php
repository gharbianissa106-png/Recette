<?php

namespace App\Form;

use App\Entity\Ingredient;
use App\Entity\RecipeIngredient;
use App\Repository\IngredientRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecipeIngredientType extends AbstractType
{
    public const UNITS = [
        'g', 'kg', 'ml', 'l',
        'cuillère à soupe', 'cuillère à café',
        'pièce', 'pincée', 'tasse',
    ];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ingredient', EntityType::class, [
                'class' => Ingredient::class,
                'choice_label' => 'name',
                'placeholder' => 'Ingrédient…',
                'label' => false,
                'query_builder' => fn (IngredientRepository $r) => $r->createQueryBuilder('i')->orderBy('i.name', 'ASC'),
            ])
            ->add('quantity', NumberType::class, [
                'label' => false,
                'html5' => true,
                'scale' => 2,
                'input' => 'string',
                'attr' => ['placeholder' => 'Quantité', 'min' => '0.01'],
            ])
            ->add('unit', ChoiceType::class, [
                'label' => false,
                'choices' => array_combine(self::UNITS, self::UNITS),
                'placeholder' => 'Unité…',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => RecipeIngredient::class]);
    }
}