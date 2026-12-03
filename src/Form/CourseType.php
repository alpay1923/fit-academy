<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use App\Repository\CategoryRepository;
use App\Repository\LevelRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PositiveOrZero;
use Vich\UploaderBundle\Form\Type\VichFileType;


class CourseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de la formation',
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenu de la formation',
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('price', NumberType::class, [
                'label' => 'Prix (€)',
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'min' => 0,
                    'step' => '0.01',
                ],
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                    new PositiveOrZero(message: 'Le prix ne peut pas être négatif'),
                ],
            ])
            ->add('imageFile', VichFileType::class, [
                'label' => 'Image',
                'required' => false,
                'allow_delete' => false,
                'asset_helper' => true,
                'attr' => [
                    'accept' => 'image/jpeg,image/png,image/webp,image/gif',
                ],
                'constraints' => [
                    new Image(
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif',
                        ],
                        mimeTypesMessage: 'Seules les images sont autorisées (JPG, PNG, WEBP, GIF).',
                    ),
                ],
            ])
            ->add('programFile', VichFileType::class, [
                'required' => false,
                'allow_delete' => false,
                'asset_helper' => true,
                'label' => 'Programme PDF',
                'attr' => [
                    'accept' => 'application/pdf',
                ],
                'constraints' => [
                    new File(
                        mimeTypes: ['application/pdf'],
                        mimeTypesMessage: 'Seuls les fichiers PDF sont autorisés.',
                    ),
                ],
            ])
            ->add('isPublished', CheckboxType::class, [
                'label' => 'Publier la formation',
                'required' => false,
            ])
            ->add('category', EntityType::class, [
                'label' => 'Categorie',
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder'  => 'Choisir une categorie',
                'query_builder' => function (CategoryRepository $repository) {
                    return $repository->findForm();
                },
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('level', EntityType::class, [
                'label' => 'Niveau',
                'class' => Level::class,
                'choice_label' => 'name',
                'placeholder'  => 'Choisir un niveau',
                'query_builder' => function (LevelRepository $repository) {
                    return $repository->findForm();
                },
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Course::class,
        ]);
    }
}
