<?php

namespace App\Form;

use App\Entity\Course;
use App\Entity\School;
use Doctrine\DBAL\Types\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CourseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('title', TextType::class, [
            'label' => 'Titre du cours'
        ])
        ->add('description', TextareaType::class, [
            'label' => 'Description',
            'attr' => ['rows' => 5]
        ])
        ->add('school', EntityType::class, [
            'class' => School::class,
            'choice_label' => 'name',
            'label' => 'École',
            'placeholder' => 'Choisir une école'
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Course::class,
        ]);
    }
}
