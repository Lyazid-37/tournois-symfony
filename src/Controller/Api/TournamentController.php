<?php

namespace App\Controller\Api;

use App\Entity\Tournament;
use App\Entity\User;
use App\Repository\TournamentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tournaments')]
class TournamentController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(TournamentRepository $repo): JsonResponse
    {
        return $this->json($repo->findAll(), context: ['groups' => 'tournament:read']);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $organizer = isset($data['organizerId']) ? $em->getRepository(User::class)->find($data['organizerId']) : null;
        if (!$organizer) {
            return $this->json(['errors' => ['organizerId' => 'Organizer not found']], 400);
        }

        $tournament = new Tournament();
        $tournament->setTournamentName($data['tournamentName'] ?? '')
                   ->setStartDate(new \DateTime($data['startDate'] ?? 'now'))
                   ->setEndDate(new \DateTime($data['endDate'] ?? 'now'))
                   ->setDescription($data['description'] ?? '')
                   ->setLocation($data['location'] ?? null)
                   ->setMaxParticipants((int) ($data['maxParticipants'] ?? 0))
                   ->setSport($data['sport'] ?? '')
                   ->setOrganizer($organizer);

        $errors = $validator->validate($tournament);
        if (count($errors) > 0) {
            $messages = [];
            foreach ($errors as $e) { $messages[$e->getPropertyPath()] = $e->getMessage(); }
            return $this->json(['errors' => $messages], 400);
        }

        $em->persist($tournament);
        $em->flush();
        return $this->json($tournament, 201, [], ['groups' => 'tournament:read']);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, TournamentRepository $repo): JsonResponse
    {
        $tournament = $repo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);
        return $this->json($tournament, context: ['groups' => 'tournament:read']);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request, TournamentRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $tournament = $repo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);

        $data = json_decode($request->getContent(), true) ?? [];
        $tournament->setTournamentName($data['tournamentName'] ?? $tournament->getTournamentName())
                   ->setDescription($data['description'] ?? $tournament->getDescription())
                   ->setLocation($data['location'] ?? $tournament->getLocation());
        $em->flush();
        return $this->json(['message' => 'Tournament updated', 'tournament' => $tournament], 200, [], ['groups' => 'tournament:read']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, TournamentRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $tournament = $repo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);

        $em->remove($tournament);
        $em->flush();
        return $this->json(['message' => 'Tournament deleted'], 200);
    }
}
