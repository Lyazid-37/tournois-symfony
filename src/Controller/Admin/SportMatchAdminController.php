<?php

namespace App\Controller\Admin;

use App\Entity\SportMatch;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\MatchStatus;
use App\Repository\SportMatchRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/matches')]
class SportMatchAdminController extends AbstractController
{
    #[Route('', name: 'admin_match_index', methods: ['GET'])]
    public function index(SportMatchRepository $repo): Response
    {
        return $this->render('admin/match/index.html.twig', ['matches' => $repo->findAll()]);
    }

    #[Route('/new', name: 'admin_match_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $match = new SportMatch();
        if ($request->isMethod('POST')) {
            $this->bind($match, $request, $em);
            $em->persist($match);
            $em->flush();
            $this->addFlash('success', 'Match créé.');
            return $this->redirectToRoute('admin_match_index');
        }
        return $this->render('admin/match/form.html.twig', $this->ctx($match, 'Créer', $em));
    }

    #[Route('/{id}/edit', name: 'admin_match_edit', methods: ['GET', 'POST'])]
    public function edit(SportMatch $match, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $this->bind($match, $request, $em);
            $em->flush();
            $this->addFlash('success', 'Match mis à jour.');
            return $this->redirectToRoute('admin_match_index');
        }
        return $this->render('admin/match/form.html.twig', $this->ctx($match, 'Modifier', $em));
    }

    #[Route('/{id}', name: 'admin_match_delete', methods: ['POST'])]
    public function delete(SportMatch $match, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $match->getId(), $request->request->get('_token'))) {
            $em->remove($match);
            $em->flush();
            $this->addFlash('success', 'Match supprimé.');
        }
        return $this->redirectToRoute('admin_match_index');
    }

    private function ctx(SportMatch $match, string $action, EntityManagerInterface $em): array
    {
        return [
            'match' => $match,
            'action' => $action,
            'tournaments' => $em->getRepository(Tournament::class)->findAll(),
            'users' => $em->getRepository(User::class)->findAll(),
            'statuses' => MatchStatus::cases(),
        ];
    }

    private function bind(SportMatch $m, Request $r, EntityManagerInterface $em): void
    {
        $d = $r->request;
        $m->setTournament($em->getRepository(Tournament::class)->find($d->get('tournamentId')))
          ->setPlayer1($em->getRepository(User::class)->find($d->get('player1Id')))
          ->setPlayer2($em->getRepository(User::class)->find($d->get('player2Id')))
          ->setMatchDate(new \DateTime($d->get('matchDate') ?: 'now'))
          ->setScorePlayer1($d->get('scorePlayer1') !== '' ? (int) $d->get('scorePlayer1') : null)
          ->setScorePlayer2($d->get('scorePlayer2') !== '' ? (int) $d->get('scorePlayer2') : null)
          ->setStatus(MatchStatus::from($d->get('status')));
    }
}
