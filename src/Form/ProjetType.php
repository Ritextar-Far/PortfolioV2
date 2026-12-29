<?php

namespace App\Form;

use App\Entity\Projet;
use App\Entity\Technologie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\UX\Dropzone\Form\DropzoneType;

class ProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Titre', TextType::class, [
                'label' => 'Titre',
            ])
            ->add('Description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('Image', DropzoneType::class, [
                'label' => 'Image du projet',
                'mapped' => false,
                'required' => $options['is_edit'] ? false : true,
                'placeholder' => 'Glissez une image ici ou cliquez pour parcourir',
                'attr' => ['accept' => 'image/*'],
                'constraints' => [
                    new File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Choisissez une image JPEG, PNG ou WebP.',
                    ),
                ],
            ])
            ->add('Lien', UrlType::class, [
                'label' => 'Lien du projet',
            ])
            ->add('Type', CheckboxType::class, [
                'label' => 'Projet personnel',
                'required' => false,
            ])
            ->add('Technologie', EntityType::class, [
                'class' => Technologie::class,
                'choice_label' => 'Nom',
                'label' => 'Technologies',
                'multiple' => true,
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Projet::class,
            'is_edit' => false,
        ]);
    }
}
