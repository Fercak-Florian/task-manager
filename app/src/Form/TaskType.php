<?php

namespace App\Form;

use App\Entity\Task;

use App\Enum\TaskPriority;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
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
                'label' => 'Titre',
                'label_attr' => [
                    'class' => 'small fw-medium'
                ]
            ])
            ->add('details', TextareaType::class, [
                'label' => 'Details',
                'label_attr' => [
                    'class' => 'small fw-medium'
                ]
            ])
            ->add('deadline', DateType::class, [
                'label' => 'Date limite',
                'label_attr' => [
                    'class' => 'small fw-medium'
                ]
            ])
            ->add('priority', EnumType::class, [
                'class' => TaskPriority::class,
                'label' => 'Priorité',
                'label_attr' => [
                    'class' => 'small fw-medium'
                ],
                'choice_label' => fn(TaskPriority $priority) => $priority->getLabel(),
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Ajouter'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Task::class,
        ]);
    }
}
