<?php

namespace App\Form;

use App\Entity\Anime;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\ORM\EntityRepository;

class AnimeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Anime Title',
                'required' => true,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
            ])
            ->add('posterFile', FileType::class, [
                'label' => 'Poster Image (max 2MB)',
                'required' => true,
                'mapped' => true,
                'data_class' => null,
            ])
            ->add('bannerFile', FileType::class, [
                'label' => 'Banner Image (max 2MB)',
                'required' => true,
                'mapped' => true,
                'data_class' => null,
            ])
            ->add('releaseDate', DateType::class, [
                'label' => 'Release Date',
                'widget' => 'single_text',
                'required' => true,
            ])
            ->add('endDate', DateType::class, [
                'label' => 'End Date',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('episodes', IntegerType::class, [
                'label' => 'Number of Episodes',
                'required' => true,
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'Ongoing' => 'Ongoing',
                    'Completed' => 'Completed',
                    'Announced' => 'Announced',
                ],
                'required' => true,
            ])
            ->add('genres', ChoiceType::class, [
                'label' => 'Genres',
                'choices' => [
                    'Action' => 'Action',
                    'Adventure' => 'Adventure',
                    'Comedy' => 'Comedy',
                    'Drama' => 'Drama',
                    'Fantasy' => 'Fantasy',
                    'Horror' => 'Horror',
                    'Mystery' => 'Mystery',
                    'Romance' => 'Romance',
                    'Sci-Fi' => 'Sci-Fi',
                    'Slice of Life' => 'Slice of Life',
                ],
                'multiple' => true,
                'expanded' => true,
                'required' => true,
            ])
            ->add('studio', TextType::class, [
                'label' => 'Studio',
                'required' => true,
            ])
            ->add('seasonsNumber', IntegerType::class, [
                'label' => 'Number of Seasons',
                'required' => true,
                'empty_data' => '1',
            ])
            ->add('parentAnime', EntityType::class, [
                'label' => 'Parent Anime',
                'class' => Anime::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('a')
                        ->orderBy('a.title', 'ASC');
                },
                'choice_label' => 'title',
                'placeholder' => 'None',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Anime::class,
        ]);
    }
}