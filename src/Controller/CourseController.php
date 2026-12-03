<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Course;
use App\Form\CommentType;
use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CourseController extends AbstractController
{
    // Liste des formations publiées
    #[Route('/courses', name: 'app_courses')]
    public function courses(CourseRepository $courseRepository, CategoryRepository $categoryRepository): Response
    {
        $courses = $courseRepository->findBy(
            ['isPublished' => true],
            ['createdAt' => 'DESC'],
        );

        $categories = $categoryRepository->findBy(
            [],
            ['name' => 'ASC']
        );

        return $this->render('course/courses.html.twig', [
            'courses' => $courses,
            'categories' => $categories,
            'currentCategory' => null,
        ]);
    }

    // Détail d'une formation + commentaires
    #[Route('/course/{slug}', name: 'app_course')]
    public function course(CourseRepository $repository, CommentRepository $commentRepository, Request $request, EntityManagerInterface $manager, string $slug): Response
    {
        $course = $repository->findOneBy(
            ['slug' => $slug]
        );

        $comments = $commentRepository->findByCourse($course);
        $average = $commentRepository->getAverageRating($course);

        $userComment = null;
        if ($this->getUser()) {
            $userComment = $commentRepository->findOneBy([
                'course' => $course,
                'user' => $this->getUser(),
            ]);
        }

        $comment = ($userComment && $userComment->isDisabled()) ? $userComment : new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$this->getUser()) {
                return $this->redirectToRoute('app_login');
            }

            if ($userComment && !$userComment->isDisabled()) {
                $this->addFlash('danger', 'Vous avez déjà commenté cette formation');
                return $this->redirectToRoute('app_course', ['slug' => $slug]);
            }

            $comment->setCourse($course)
                ->setUser($this->getUser())
                ->setIsDisabled(false);

            if (!$userComment) {
                $comment->setCreatedAt(new \DateTimeImmutable());
                $manager->persist($comment);
            }

            $manager->flush();

            $this->addFlash('success', 'Votre commentaire a bien été ajouté');

            return $this->redirectToRoute('app_course', ['slug' => $slug]);
        }

        return $this->render('course/course.html.twig', [
            'course' => $course,
            'comments' => $comments,
            'average' => $average,
            'form' => $form,
            'userComment' => $userComment,
        ]);
    }

    // Formations filtrées par catégorie
    #[Route('/courses/{slug}', name: 'app_courses_category')]
    public function coursesCat(CourseRepository $courseRepository, CategoryRepository $categoryRepository, string $slug): Response
    {
        $courses = $courseRepository->findByCategory($slug);

        $categories = $categoryRepository->findBy(
            [],
            ['name' => 'ASC']
        );

        return $this->render('course/courses.html.twig', [
            'courses' => $courses,
            'categories' => $categories,
            'currentCategory' => $slug,
        ]);
    }
}
