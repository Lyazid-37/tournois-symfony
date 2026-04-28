<?php

namespace App\Controller\Api;

use App\Entity\{SportMatch, Tournament};
use App\Repository\{SportMatchRepository, UserRepository};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\Routing\Annotation\Route;

class SportMatchController extends AbstractController
{
    #[Route('/api/tournaments/{id}/sport-matchs', methods: ['GET'])]
    public function index(Tournament $tournament): JsonResponse 
    {
        return $this->json($tournament->getGames(), context: ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{id}/sport-matchs', methods: ['POST'])]
    public function create(Tournament $tournament, Request $request, UserRepository $userRepo, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
        $p1 = $userRepo->find($data['player1Id'] ?? 0);
        $p2 = $userRepo->find($data['player2Id'] ?? 0);

        if (!$p1 || !$p2) return $this->json(['error' => 'Players not found'], 404);

        $match = new SportMatch();
        $match->setTournament($tournament)
              ->setPlayer1($p1)->setPlayer2($p2)
              ->setMatchDate(new \DateTime($data['matchDate'] ?? 'now'))
              ->setStatus('en attente')
              ->setScorePlayer1(0)->setScorePlayer2(0);

        $em->persist($match);
        $em->flush();
        return $this->json($match, 201, [], ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}', methods: ['GET'])]
    public function show(int $idSportMatchs, SportMatchRepository $repo): JsonResponse 
    {
        $match = $repo->find($idSportMatchs);
        return $this->json($match, context: ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}', methods: ['PUT'])]
    public function update(int $idSportMatchs, Request $request, SportMatchRepository $repo, EntityManagerInterface $em): JsonResponse 
    {
        $match = $repo->find($idSportMatchs);
        $data = json_decode($request->getContent(), true);
        
        // Logique de score (Attention : la restriction "propriétaire ou admin" se fait via le firewall de sécurité 
        // ou manuellement via $this->getUser(), mais ici on applique les scores fournis)
        $match->setScorePlayer1($data['scorePlayer1'] ?? $match->getScorePlayer1())
              ->setScorePlayer2($data['scorePlayer2'] ?? $match->getScorePlayer2());

        $em->flush();
        return $this->json($match, context: ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}', methods: ['DELETE'])]
    public function delete(int $idSportMatchs, SportMatchRepository $repo, EntityManagerInterface $em): JsonResponse 
    {
        $match = $repo->find($idSportMatchs);
        $em->remove($match);
        $em->flush();
        return $this->json(null, 204);
    }
}
?>
