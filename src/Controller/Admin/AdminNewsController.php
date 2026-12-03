<?php

namespace App\Controller\Admin;

use App\Entity\News;
use App\Form\NewsType;
use App\Repository\NewsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class AdminNewsController extends AbstractController
{
    // Liste admin des actualités (paginée)
    #[Route('/admin/news', name: 'app_admin_news')]
    public function news(NewsRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $news = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($news, $request->query->getInt('page', 1), 10);

        return $this->render('admin/news/news.html.twig', [
            'news' => $pagination,
        ]);
    }

    // Création d'une actualité
    #[Route('/admin/news/new', name: 'app_admin_newnews')]
    public function newNews(Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $news = new News();
        $form = $this->createForm(NewsType::class, $news);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $news->setCreatedAt(new \DateTimeImmutable())
                ->setUpdatedAt(new \DateTimeImmutable())
                ->setSlug($slugger->slug($news->getName()))
                ->setUser($this->getUser());

            if (!$news->getImage()) {
                $news->setImage('1.jpg');
            }

            $manager->persist($news);
            $manager->flush();

            $this->addFlash(
                'info',
                'L\'actualité a bien été ajoutée'
            );

            return $this->redirectToRoute('app_admin_news');
        }

        return $this->render('admin/news/newnews.html.twig', [
            'form' => $form,
        ]);
    }

    // Modification d'une actualité
    #[Route('/admin/news/edit/{id}', name: 'app_admin_editnews')]
    public function editNews(News $news, Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(NewsType::class, $news);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $news->setUpdatedAt(new \DateTimeImmutable())
                ->setSlug($slugger->slug($news->getName()));
            $manager->flush();

            return $this->redirectToRoute('app_admin_news');
        }

        return $this->render('admin/news/editnews.html.twig', [
            'form' => $form,
            'news' => $news,
        ]);
    }

    // Suppression d'une actualité
    #[Route('/admin/news/delete/{id}', name: 'app_admin_news_delete')]
    public function deleteNews(News $news, EntityManagerInterface $manager): Response
    {
        $manager->remove($news);
        $manager->flush();

        return $this->redirectToRoute('app_admin_news');
    }
}
