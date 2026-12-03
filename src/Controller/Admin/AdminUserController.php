<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\AdminUserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdminUserController extends AbstractController
{
    // Liste admin des utilisateurs (paginée + filtre rôle)
    #[Route('/admin/users', name: 'app_admin_users')]
    public function users(UserRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $allowedRoles = ['ROLE_USER', 'ROLE_ADMIN', 'ROLE_SUPER_ADMIN'];
        $role = $request->query->get('role');
        if (!in_array($role, $allowedRoles, true)) {
            $role = null;
        }

        $users = $repository->findForPaginationFilter($role);
        $pagination = $paginator->paginate($users, $request->query->getInt('page', 1), 10);

        return $this->render('admin/user/users.html.twig', [
            'users' => $pagination,
            'currentRole' => $role,
        ]);
    }

    // Création d'un utilisateur
    #[Route('/admin/users/new', name: 'app_admin_newuser')]
    public function newUser(Request $request, EntityManagerInterface $manager, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(AdminUserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword($hasher->hashPassword($user, $plainPassword))
                ->setRoles(['ROLE_USER'])
                ->setIsDisabled(false)
                ->setCreatedAt(new \DateTimeImmutable())
                ->setUpdatedAt(new \DateTimeImmutable());

            if (!$user->getImageName()) {
                $user->setImageName('default.jpg');
            }

            $manager->persist($user);
            $manager->flush();

            $this->addFlash('info', 'L\'utilisateur a bien été ajouté');

            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/user/newuser.html.twig', [
            'form' => $form,
        ]);
    }

    // Passe un user en admin (ou le retire)
    #[Route('/admin/users/promote/{id}', name: 'app_admin_users_promote')]
    public function promoteUser(User $user, EntityManagerInterface $manager): Response
    {
        if (in_array('ROLE_SUPER_ADMIN', $user->getRoles(), true)) {
            return $this->redirectToRoute('app_admin_users');
        }

        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $user->setRoles(['ROLE_USER']);
        } else {
            $user->setRoles(['ROLE_ADMIN']);
        }

        $user->setUpdatedAt(new \DateTimeImmutable());
        $manager->flush();

        return $this->redirectToRoute('app_admin_users');
    }

    // Active ou désactive un compte
    #[Route('/admin/users/view/{id}', name: 'app_admin_users_view')]
    public function viewUser(User $user, EntityManagerInterface $manager): Response
    {
        $user->setIsDisabled(!$user->isDisabled());
        $user->setUpdatedAt(new \DateTimeImmutable());
        $manager->flush();

        return $this->redirectToRoute('app_admin_users');
    }

    // Suppression d'un utilisateur (super admin)
    #[Route('/admin/users/delete/{id}', name: 'app_admin_users_delete')]
    #[IsGranted('ROLE_SUPER_ADMIN')]
    public function deleteUser(User $user, EntityManagerInterface $manager): Response
    {
        if (in_array('ROLE_SUPER_ADMIN', $user->getRoles(), true)) {
            return $this->redirectToRoute('app_admin_users');
        }

        $manager->remove($user);
        $manager->flush();

        return $this->redirectToRoute('app_admin_users');
    }
}
