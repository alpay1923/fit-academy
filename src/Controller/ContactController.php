<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

use Symfony\Component\HttpFoundation\Request;
use App\Class\Contact;
use App\Entity\ContactMessage;
use App\Entity\User;
use App\Form\ContactType;
use Doctrine\ORM\EntityManagerInterface;

final class ContactController extends AbstractController
{
    // Formulaire de contact + enregistrement admin (+ email si mailer actif)
    #[Route('/contact', name: 'app_contact')]
    public function contact(MailerInterface $mailer, Request $request, EntityManagerInterface $manager): Response
    {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            /** @var User $admin */
            $admin = $form->get('admin')->getData();

            $contactMessage = (new ContactMessage())
                ->setFirstName($contact->getFirstName())
                ->setLastName($contact->getLastName())
                ->setEmail($contact->getEmail())
                ->setSubject($contact->getSubject())
                ->setMessage($contact->getMessage())
                ->setRecipient($admin)
                ->setCreatedAt(new \DateTimeImmutable())
                ->setIsRead(false);

            $manager->persist($contactMessage);
            $manager->flush();

            try {
                $email = (new Email())
                    ->from($contact->getEmail())
                    ->to($admin->getEmail())
                    ->subject($contact->getSubject())
                    ->text($contact->getMessage());
                $mailer->send($email);
            } catch (\Throwable) {
                // Message déjà enregistré en admin même si l'email échoue
            }

            $this->addFlash('success', 'Votre message a bien été envoyé');

            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/contact.html.twig', [
            'form' => $form,
        ]);
    }
}
