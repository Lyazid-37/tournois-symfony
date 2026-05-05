<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserController extends AbstractController
{
    #[Route('/api/register', methods: ['POST'])]
    public function register(Request $request, UserPasswordHasherInterface $hasher, EntityManagerInterface $em, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $user = new User();
        $user->setLastName($data['lastName'] ?? '')
             ->setFirstName($data['firstName'] ?? '')
             ->setUsername($data['username'] ?? '')
             ->setEmailAddress($data['emailAddress'] ?? '');

        $errors = $validator->validate($user);
        if (count($errors) > 0 || empty($data['password'])) {
            $messages = [];
            foreach ($errors as $e) { $messages[$e->getPropertyPath()] = $e->getMessage(); }
            if (empty($data['password'])) { $messages['password'] = 'This value should not be blank.'; }
            return $this->json(['errors' => $messages], 400);
        }

        $user->setPassword($hasher->hashPassword($user, $data['password']));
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
    public function show(int $id, UserRepository $repo): JsonResponse
    {
        $user = $repo->find($id);
        if (!$user) return $this->json(['error' => 'User not found'], 404);
        return $this->json($user, context: ['groups' => 'user:read']);
    }

    #[Route('/api/players/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request, UserRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $user = $repo->find($id);
        if (!$user) return $this->json(['error' => 'User not found'], 404);

        $data = json_decode($request->getContent(), true) ?? [];
        $user->setFirstName($data['firstName'] ?? $user->getFirstName())
             ->setLastName($data['lastName'] ?? $user->getLastName());
        $em->flush();
        return $this->json(['message' => 'User updated', 'user' => $user], 200, [], ['groups' => 'user:read']);
    }

    #[Route('/api/players/{id}', methods: ['DELETE'])]
    public function delete(int $id, UserRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $user = $repo->find($id);
        if (!$user) return $this->json(['error' => 'User not found'], 404);

        $em->remove($user);
        $em->flush();
        return $this->json(['message' => 'User deleted'], 200);
    }
}
