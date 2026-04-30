<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Enum\UserStatus;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/users')]
class UserAdminController extends AbstractController
{
    #[Route('', name: 'admin_user_index', methods: ['GET'])]
    public function index(UserRepository $repo): Response
    {
        return $this->render('admin/user/index.html.twig', ['users' => $repo->findAll()]);
    }

    #[Route('/new', name: 'admin_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        if ($request->isMethod('POST')) {
            $this->bind($user, $request, $hasher, true);
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur créé.');
            return $this->redirectToRoute('admin_user_index');
        }
        return $this->render('admin/user/form.html.twig', ['user' => $user, 'action' => 'Créer', 'statuses' => UserStatus::cases()]);
    }

    #[Route('/{id}/edit', name: 'admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(User $user, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        if ($request->isMethod('POST')) {
            $this->bind($user, $request, $hasher, false);
            $em->flush();
            $this->addFlash('success', 'Utilisateur mis à jour.');
            return $this->redirectToRoute('admin_user_index');
        }
        return $this->render('admin/user/form.html.twig', ['user' => $user, 'action' => 'Modifier', 'statuses' => UserStatus::cases()]);
    }

    #[Route('/{id}', name: 'admin_user_delete', methods: ['POST'])]
    public function delete(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->request->get('_token'))) {
            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur supprimé.');
        }
        return $this->redirectToRoute('admin_user_index');
    }

    private function bind(User $u, Request $r, UserPasswordHasherInterface $hasher, bool $passwordRequired): void
    {
        $d = $r->request;
        $u->setLastName($d->get('lastName'))
          ->setFirstName($d->get('firstName'))
          ->setUsername($d->get('username'))
          ->setEmailAddress($d->get('emailAddress'))
          ->setStatus(UserStatus::from($d->get('status')));
        $u->setRoles($d->get('isAdmin') ? ['ROLE_ADMIN'] : []);
        $password = $d->get('password');
        if ($password) {
            $u->setPassword($hasher->hashPassword($u, $password));
        } elseif ($passwordRequired) {
            $u->setPassword($hasher->hashPassword($u, 'changeme'));
        }
    }
}
