<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/register', methods: ['POST'])]
    public function register(Request $request, UserPasswordHasherInterface $hasher, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['lastName'], $data['firstName'], $data['username'], $data['emailAddress'], $data['password'])) {
            return $this->json(['error' => 'Missing fields'], 400);
        }

        $user = new User();
        $user->setLastName($data['lastName'])
             ->setFirstName($data['firstName'])
             ->setUsername($data['username'])
             ->setEmailAddress($data['emailAddress'])
             ->setStatus('actif')
             ->setPassword($hasher->hashPassword($user, $data['password']));

        $em->persist($user);
        $em->flush();
        return $this->json($user, 201, [], ['groups' => 'user:read']);
    }

    #[Route('/api/players', methods: ['GET'])]
    public function index(UserRepository $repo): JsonResponse 
    {
        return $this->json($repo->findAll(), context: ['groups' => 'user:read']);
    }

    #[Route('/api/players/{id}', methods: ['GET'])]
    public function show(User $user): JsonResponse 
    {
        return $this->json($user, context: ['groups' => 'user:read']);
    }

    #[Route('/api/players/{id}', methods: ['PUT'])]
    public function update(User $user, Request $request, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
        $user->setFirstName($data['firstName'] ?? $user->getFirstName())
             ->setLastName($data['lastName'] ?? $user->getLastName());
        $em->flush();
        return $this->json($user, context: ['groups' => 'user:read']);
    }

    #[Route('/api/players/{id}', methods: ['DELETE'])]
    public function delete(User $user, EntityManagerInterface $em): JsonResponse 
    {
        $em->remove($user);
        $em->flush();
        return $this->json(null, 204);
    }
}

?>
