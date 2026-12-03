<?php

namespace App\Form;

use App\Class\Contact;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                    new Email(message: 'Email invalide'),
                ],
            ])
            ->add('subject', TextType::class, [
                'label' => 'Sujet',
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'attr' => ['rows' => 5],
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
            ->add('admin', EntityType::class, [
                'label' => 'Destinataire',
                'class' => User::class,
                'choice_label' => function (User $user) {
                    return $user->getFirstName().' '.$user->getLastName();
                },
                'mapped' => false,
                'placeholder' => 'Choisir un administrateur',
                'query_builder' => function (UserRepository $repository) {
                    return $repository->findAdmins();
                },
                'required' => true,
                'constraints' => [
                    new NotBlank(message: 'Champ obligatoire'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contact::class,
        ]);
    }
}
