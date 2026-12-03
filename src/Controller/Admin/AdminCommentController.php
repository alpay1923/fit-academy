<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminCommentController extends AbstractController
{
    // Liste admin des commentaires (paginée)
    #[Route('/admin/comments', name: 'app_admin_comments')]
    public function comments(CommentRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $comments = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($comments, $request->query->getInt('page', 1), 10);

        return $this->render('admin/comments/comments.html.twig', [
            'comments' => $pagination,
        ]);
    }

    // Active ou désactive un commentaire
    #[Route('/admin/comments/view/{id}', name: 'app_admin_comments_view')]
    public function viewComment(Comment $comment, EntityManagerInterface $manager): Response
    {
        $comment->setIsDisabled(!$comment->isDisabled());
        $manager->flush();

        if ($comment->isDisabled()) {
            $this->addFlash(
                'warning',
                'Le commentaire a été désactivé. L\'utilisateur doit reformuler son contenu.'
            );
        } else {
            $this->addFlash(
                'info',
                'Le commentaire a été réactivé'
            );
        }

        return $this->redirectToRoute('app_admin_comments');
    }

    // Suppression d'un commentaire
    #[Route('/admin/comments/delete/{id}', name: 'app_admin_comments_delete')]
    public function deleteComment(Comment $comment, EntityManagerInterface $manager): Response
    {
        $manager->remove($comment);
        $manager->flush();

        return $this->redirectToRoute('app_admin_comments');
    }
}
