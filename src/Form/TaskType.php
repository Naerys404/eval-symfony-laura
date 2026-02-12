<?php

namespace App\Form;

use App\Entity\Task;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'attr'=> [
                    'placeholder'=>"Titre de la tâche"
                    ]
            ])
            ->add('content', TextareaType::class, [
                'attr'=> [
                    'placeholder'=>"Contenu de la tâche"
                    ]
            ])
            ->add('createdAt', DateTimeType::class, [
                'widget' => 'single_text',
                'label'=>"Date de création"
            ])
            ->add('expiredAt', DateTimeType::class, [
                'widget' => 'single_text',
                'label'=>"Date d'expiration"
            ])
            ->add('submit', SubmitType::class, [])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Task::class,
            'sanitize_html' => true,
        ]);
    }
}
