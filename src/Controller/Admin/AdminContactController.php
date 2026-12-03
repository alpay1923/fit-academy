<?php

namespace App\Controller\Admin;

use App\Entity\ContactMessage;
use App\Repository\ContactMessageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminContactController extends AbstractController
{
    // Liste des messages de contact
    #[Route('/admin/messages', name: 'app_admin_messages')]
    public function messages(ContactMessageRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $messages = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($messages, $request->query->getInt('page', 1), 10);

        return $this->render('admin/messages/messages.html.twig', [
            'messages' => $pagination,
        ]);
    }

    // Marque un message comme lu / non lu
    #[Route('/admin/messages/read/{id}', name: 'app_admin_messages_read')]
    public function readMessage(ContactMessage $message, EntityManagerInterface $manager): Response
    {
        $message->setIsRead(!$message->isRead());
        $manager->flush();

        return $this->redirectToRoute('app_admin_messages');
    }

    // Suppression d'un message
    #[Route('/admin/messages/delete/{id}', name: 'app_admin_messages_delete')]
    public function deleteMessage(ContactMessage $message, EntityManagerInterface $manager): Response
    {
        $manager->remove($message);
        $manager->flush();

        $this->addFlash('success', 'Le message a été supprimé.');

        return $this->redirectToRoute('app_admin_messages');
    }
}
