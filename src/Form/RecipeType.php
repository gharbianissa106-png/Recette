<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use App\Enum\Difficulty;
use App\Repository\CategoryRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class RecipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titre'])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => ['rows' => 3],
            ])
            ->add('steps', TextareaType::class, [
                'label' => 'Étapes de préparation',
                'help' => 'Une étape par ligne.',
                'attr' => ['rows' => 6],
            ])
            ->add('preparationTime', IntegerType::class, [
                'label' => 'Préparation (min)',
                'empty_data' => '0',
                'attr' => ['min' => 0],
            ])
            ->add('cookingTime', IntegerType::class, [
                'label' => 'Cuisson (min)',
                'empty_data' => '0',
                'attr' => ['min' => 0],
            ])
            ->add('servings', IntegerType::class, [
                'label' => 'Nombre de personnes',
                'empty_data' => '1',
                'attr' => ['min' => 1],
            ])
            ->add('difficulty', EnumType::class, [
                'class' => Difficulty::class,
                'label' => 'Difficulté',
                'choice_label' => fn (Difficulty $d) => $d->label(),
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'label' => 'Catégorie',
                'choice_label' => 'name',
                'placeholder' => 'Choisir une catégorie',
                'query_builder' => fn (CategoryRepository $r) => $r->createQueryBuilder('c')->orderBy('c.name', 'ASC'),
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Image (JPG, PNG ou WebP, 2 Mo max)',
                'mapped' => false,
                'required' => false,
                'attr' => ['accept' => 'image/jpeg,image/png,image/webp'],
                'constraints' => [
                    new Image(
                        maxSize: '2M',
                        maxSizeMessage: 'L\'image est trop lourde ({{ size }} {{ suffix }}). Maximum : {{ limit }} {{ suffix }}.',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Format non autorisé. Utilisez JPG, PNG ou WebP.',
                    ),
                ],
            ])
            ->add('recipeIngredients', CollectionType::class, [
                'entry_type' => RecipeIngredientType::class,
                'entry_options' => ['label' => false],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'label' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Recipe::class]);
    }
}