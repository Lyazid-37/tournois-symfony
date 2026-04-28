<?php

namespace App\Controller\Api;

use App\Entity\Tournament;
use App\Repository\TournamentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/tournaments')]
class TournamentController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(TournamentRepository $repo): JsonResponse 
    {
        return $this->json($repo->findAll(), context: ['groups' => 'tournament:read']);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['tournamentName'], $data['startDate'], $data['endDate'], $data['description'])) {
            return $this->json(['error' => 'Missing fields'], 400);
        }

        $tournament = new Tournament();
        $tournament->setTournamentName($data['tournamentName'])
                   ->setStartDate(new \DateTime($data['startDate']))
                   ->setEndDate(new \DateTime($data['endDate']))
                   ->setDescription($data['description'])
                   ->setLocation($data['location'] ?? null)
                   ->setMaxParticipants($data['maxParticipants'] ?? 0)
                   ->setSport($data['sport'] ?? 'N/A');
        
        $em->persist($tournament);
        $em->flush();
        return $this->json($tournament, 201, [], ['groups' => 'tournament:read']);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Tournament $tournament): JsonResponse 
    {
        return $this->json($tournament, context: ['groups' => 'tournament:read']);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Tournament $tournament, Request $request, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
        $tournament->setTournamentName($data['tournamentName'] ?? $tournament->getTournamentName())
                   ->setDescription($data['description'] ?? $tournament->getDescription())
                   ->setLocation($data['location'] ?? $tournament->getLocation());
        $em->flush();
        return $this->json($tournament, context: ['groups' => 'tournament:read']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Tournament $tournament, EntityManagerInterface $em): JsonResponse 
    {
        $em->remove($tournament);
        $em->flush();
        return $this->json(null, 204);
    }
}

?>