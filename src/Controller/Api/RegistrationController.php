<?php

namespace App\Controller\Api;

use App\Entity\{Registration, Tournament};
use App\Enum\RegistrationStatus;
use App\Repository\{UserRepository, RegistrationRepository};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/api/tournaments/{id}/registrations', methods: ['GET'])]
    public function index(Tournament $tournament): JsonResponse 
    {
        return $this->json($tournament->getRegistrations(), context: ['groups' => 'registration:read']);
    }

    #[Route('/api/tournaments/{id}/registrations', methods: ['POST'])]
    public function create(Tournament $tournament, Request $request, UserRepository $userRepo, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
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
        return $this->json($reg, 201, [], ['groups' => 'registration:read']);
    }

    #[Route('/api/tournaments/{idTournament}/registrations/{idRegistration}', methods: ['DELETE'])]
    public function delete(int $idRegistration, RegistrationRepository $regRepo, EntityManagerInterface $em): JsonResponse 
    {
        $reg = $regRepo->find($idRegistration);
        if (!$reg) return $this->json(['error' => 'Not found'], 404);
        
        $em->remove($reg);
        $em->flush();
        return $this->json(null, 204);
    }
}

?>