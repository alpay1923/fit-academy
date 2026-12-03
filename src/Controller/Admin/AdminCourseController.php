<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Form\CourseType;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;


final class AdminCourseController extends AbstractController
{
    // Liste admin des formations (paginée)
    #[Route('/admin/courses', name: 'app_admin_courses')]
    public function courses(CourseRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $courses = $repository->findForPaginationFilter();
        
        $pagination = $paginator->paginate($courses, $request->query->getInt('page', 1), 10);
        return $this->render('admin/courses/courses.html.twig', [
            'courses' => $pagination,
        ]);
    }

    // Création d'une formation
    #[Route('/admin/courses/new', name: 'app_admin_newcourse')]
    public function newCourse(Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $course = new Course();
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $course->setCreatedAt(new \DateTimeImmutable())
                 ->setUpdatedAt(new \DateTimeImmutable())
                 ->setSlug($slugger->slug($course->getName()))
                 ->setUser($this->getUser());
            if ($course->isPublished() === null) {
                $course->setIsPublished(false);
            }
            if (!$course->getImage()) {
                $course->setImage('1.jpg');
            }
            $manager->persist($course);
            $manager->flush();
            $this->addFlash(
                'info',
                'La formation a bien été ajoutée'
            );
            return $this->redirectToRoute('app_admin_courses');
        }
        return $this->render('admin/courses/newcourse.html.twig',[
            'form' => $form]
        );
    }

    // Suppression d'une formation
    #[Route('/admin/courses/delete/{id}', name: 'app_admin_courses_delete')]
    public function deleteCourse(Course $course, EntityManagerInterface $manager): Response
    {
        $manager->remove($course);
        $manager->flush();
        return $this->redirectToRoute('app_admin_courses');
    }

    // Modification d'une formation
    #[Route('/admin/courses/edit/{id}', name: 'app_admin_editcourse')]
    public function editCourse(Course $course, Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $course->setUpdatedAt(new \DateTimeImmutable())
                 ->setSlug($slugger->slug($course->getName()));
            $manager->flush();

            return $this->redirectToRoute('app_admin_courses');
        }
        return $this->render('admin/courses/editcourse.html.twig',[
            'form' => $form,
            'course' => $course,
        ]);
    }

    // Publie ou masque une formation
    #[Route('/admin/courses/view/{id}', name: 'app_admin_courses_view')]
    public function viewCourse(Course $course, EntityManagerInterface $manager): Response
    {
        $course->setIsPublished(!$course->isPublished());
        $manager->flush();
        return $this->redirectToRoute('app_admin_courses');
    }
}
