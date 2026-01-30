<?php

namespace App\Form;

use App\Entity\Course;
use App\Entity\Student;
use Doctrine\DBAL\Types\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StudentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('name', TextType::class, [
            'label' => 'Nom complet'
        ])
        ->add('email', EmailType::class, [
            'label' => 'Adresse email'
        ])
        ->add('courses', EntityType::class, [
            'class' => Course::class,
            'choice_label' => 'title',
            'multiple' => true,
            'expanded' => true,
            'label' => 'Cours suivis',
            'required' => false
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Student::class,
        ]);
    }
}
