<?php

namespace App\Controller\Api;

use App\Entity\{SportMatch, Tournament};
use App\Enum\MatchStatus;
use App\Enum\RegistrationStatus;
use App\Event\ScoreUpdatedEvent;
use App\Event\TournamentWonEvent;
use App\Repository\{SportMatchRepository, UserRepository, RegistrationRepository};
use App\Security\Voter\MatchScoreVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class SportMatchController extends AbstractController
{
    #[Route('/api/tournaments/{id}/sport-matchs', methods: ['GET'])]
    public function index(int $id, \App\Repository\TournamentRepository $tRepo): JsonResponse
    {
        $tournament = $tRepo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);
        return $this->json($tournament->getGames(), context: ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{id}/sport-matchs', methods: ['POST'])]
    public function create(int $id, \App\Repository\TournamentRepository $tRepo, Request $request, UserRepository $userRepo, RegistrationRepository $regRepo, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $tournament = $tRepo->find($id);
        if (!$tournament) return $this->json(['error' => 'Tournament not found'], 404);
        $data = json_decode($request->getContent(), true);
        $p1 = $userRepo->find($data['player1Id'] ?? 0);
        $p2 = $userRepo->find($data['player2Id'] ?? 0);

        if (!$p1 || !$p2) return $this->json(['error' => 'Players not found'], 404);

        foreach ([$p1, $p2] as $player) {
            $reg = $regRepo->findOneBy(['tournament' => $tournament, 'player' => $player]);
            if (!$reg || $reg->getStatus() !== RegistrationStatus::CONFIRMED) {
                return $this->json(['error' => 'Player ' . $player->getId() . ' has no confirmed registration in this tournament'], 400);
            }
        }

        $match = new SportMatch();
        $match->setTournament($tournament)
              ->setPlayer1($p1)->setPlayer2($p2)
              ->setMatchDate(new \DateTime($data['matchDate'] ?? 'now'))
              ->setStatus(MatchStatus::PENDING);

        $em->persist($match);
        $em->flush();
        return $this->json($match, 201, [], ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}', methods: ['GET'])]
    public function show(int $idSportMatchs, SportMatchRepository $repo): JsonResponse
    {
        $match = $repo->find($idSportMatchs);
        if (!$match) return $this->json(['error' => 'Match not found'], 404);
        return $this->json($match, context: ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}', methods: ['PUT'])]
    public function update(int $idSportMatchs, Request $request, SportMatchRepository $repo, EntityManagerInterface $em, EventDispatcherInterface $dispatcher): JsonResponse
    {
        $match = $repo->find($idSportMatchs);
        if (!$match) return $this->json(['error' => 'Match not found'], 404);

        $this->denyAccessUnlessGranted(MatchScoreVoter::EDIT_SCORE, $match);

        $data = json_decode($request->getContent(), true);
        $match->setScorePlayer1($data['scorePlayer1'] ?? $match->getScorePlayer1())
              ->setScorePlayer2($data['scorePlayer2'] ?? $match->getScorePlayer2());

        $becameFinished = false;
        if ($match->getScorePlayer1() !== null && $match->getScorePlayer2() !== null
            && $match->getStatus() !== MatchStatus::FINISHED) {
            $match->setStatus(MatchStatus::FINISHED);
            $becameFinished = true;
        }

        $em->flush();

        if (!$this->isGranted('ROLE_ADMIN')) {
            $dispatcher->dispatch(new ScoreUpdatedEvent($match));
        }

        if ($becameFinished) {
            $tournament = $match->getTournament();
            $winner = $match->getScorePlayer1() > $match->getScorePlayer2()
                ? $match->getPlayer1()
                : ($match->getScorePlayer2() > $match->getScorePlayer1() ? $match->getPlayer2() : null);

            $allFinished = true;
            foreach ($tournament->getGames() as $g) {
                if ($g->getStatus() !== MatchStatus::FINISHED) { $allFinished = false; break; }
            }
            if ($allFinished && $winner) {
                $tournament->setWinner($winner);
                $em->flush();
                $dispatcher->dispatch(new TournamentWonEvent($tournament, $winner));
            }
        }

        return $this->json($match, context: ['groups' => 'match:read']);
    }

    #[Route('/api/tournaments/{idTournament}/sport-matchs/{idSportMatchs}', methods: ['DELETE'])]
    public function delete(int $idSportMatchs, SportMatchRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $match = $repo->find($idSportMatchs);
        if (!$match) return $this->json(['error' => 'Match not found'], 404);
        $em->remove($match);
        $em->flush();
        return $this->json(['message' => 'Match deleted'], 200);
    }
}
