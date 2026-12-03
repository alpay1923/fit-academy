<?php

namespace App\Controller;

use App\Repository\NewsRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewsController extends AbstractController
{
    // Liste paginée des actualités
    #[Route('/news', name: 'app_news')]
    public function news(NewsRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $query = $repository->findForPaginationFilter();

        $news = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );

        return $this->render('news/news.html.twig', [
            'news' => $news,
        ]);
    }
}
