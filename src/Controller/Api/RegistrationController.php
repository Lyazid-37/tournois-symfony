<?php

namespace App\Controller\Api;

use App\Entity\{Registration, Tournament};
use App\Enum\RegistrationStatus;
use App\Repository\{TournamentRepository, UserRepository, RegistrationRepository};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/api/tournaments/{id}/registrations', methods: ['GET'])]
    public function index(int $id, TournamentRepository $repo): JsonResponse
    {
        $tournament = $repo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);
        return $this->json($tournament->getRegistrations(), context: ['groups' => ['registration:read', 'registration:read:email']]);
    }

    #[Route('/api/tournaments/{id}/registrations', methods: ['POST'])]
    public function create(int $id, Request $request, TournamentRepository $repo, UserRepository $userRepo, EntityManagerInterface $em): JsonResponse
    {
        $tournament = $repo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);

        $data = json_decode($request->getContent(), true) ?? [];
        $user = $userRepo->find($data['playerId'] ?? 0);

        if (!$user) return $this->json(['error' => 'User not found'], 404);

        $status = RegistrationStatus::tryFrom($data['status'] ?? '') ?? RegistrationStatus::PENDING;

        $reg = new Registration();
        $reg->setTournament($tournament)
            ->setPlayer($user)
            ->setRegistrationDate(new \DateTime())
            ->setStatus($status);

        $em->persist($reg);
        $em->flush();
        return $this->json($reg, 201, [], ['groups' => ['registration:read', 'registration:read:email']]);
    }

    #[Route('/api/tournaments/{idTournament}/registrations/{idRegistration}', methods: ['DELETE'])]
    public function delete(int $idTournament, int $idRegistration, TournamentRepository $tRepo, RegistrationRepository $regRepo, EntityManagerInterface $em): JsonResponse
    {
        if (!$tRepo->find($idTournament)) return $this->json(['error' => 'Tournament not found'], 404);

        $reg = $regRepo->find($idRegistration);
        if (!$reg) return $this->json(['error' => 'Registration not found'], 404);

        $em->remove($reg);
        $em->flush();
        return $this->json(['message' => 'Registration deleted'], 200);
    }
}
