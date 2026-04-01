<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'attr' => ['class' => 'w-full bg-gray-100 rounded h-10 outline-none p-2'],
                'required'   => false,
                'label' => 'Entrez votre email',
                'label_attr' => ['class' => 'text-lg text-blue-500'],
                'constraints' => [new Assert\NotBlank()]
            ])
            ->add('username', TextType::class, [
                'attr' => ['class' => 'w-full bg-gray-100 rounded h-10 outline-none p-2'],
                'required'   => false,
                'label' => 'Entrez votre nom d\'utilisateur',
                'label_attr' => ['class' => 'text-lg text-blue-500'],
                'constraints' => [new Assert\NotBlank()]
            ])
            ->add('plainPassword', PasswordType::class, [
                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password', 'class' => 'w-full bg-gray-100 rounded h-10 outline-none p-2'],
                'required'   => false,
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Please enter a password',
                    ),
                    new Assert\Length(
                        min: 6,
                        minMessage: 'Your password should be at least {{ limit }} characters',
                        // max length allowed by Symfony for security reasons
                        max: 4096,
                    ),
                ],
                'label' => 'Entrez votre mot de passe',
                'label_attr' => ['class' => 'text-lg text-blue-500']
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'label_attr' => ['class' => 'text-lg text-blue-500'],
                'attr' => ['class' => 'mx-1'],
                'constraints' => [
                    new Assert\IsTrue(
                        message: 'You should agree to our terms.',
                    ),
                ],
            ])

            ->add('enregistrer', SubmitType::class, [
                'attr' => ['class' => 'bg-blue-300 p-3 border-none rounded hover:cursor-pointer hover:bg-blue-500 hover:text-white hover:font-bold w-max mt-5'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'error_mapping' => [
                ''
            ],
        ]);
    }
}
