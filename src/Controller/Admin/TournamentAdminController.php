<?php

namespace App\Controller\Admin;

use App\Entity\Tournament;
use App\Entity\User;
use App\Repository\TournamentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/tournaments')]
class TournamentAdminController extends AbstractController
{
    #[Route('', name: 'admin_tournament_index', methods: ['GET'])]
    public function index(TournamentRepository $repo): Response
    {
        return $this->render('admin/tournament/index.html.twig', ['tournaments' => $repo->findAll()]);
    }

    #[Route('/new', name: 'admin_tournament_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $tournament = new Tournament();
        if ($request->isMethod('POST')) {
            $this->bind($tournament, $request, $em);
            $em->persist($tournament);
            $em->flush();
            $this->addFlash('success', 'Tournoi créé.');
            return $this->redirectToRoute('admin_tournament_index');
        }
        return $this->render('admin/tournament/form.html.twig', [
            'tournament' => $tournament,
            'users' => $em->getRepository(User::class)->findAll(),
            'action' => 'Créer',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_tournament_edit', methods: ['GET', 'POST'])]
    public function edit(Tournament $tournament, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $this->bind($tournament, $request, $em);
            $em->flush();
            $this->addFlash('success', 'Tournoi mis à jour.');
            return $this->redirectToRoute('admin_tournament_index');
        }
        return $this->render('admin/tournament/form.html.twig', [
            'tournament' => $tournament,
            'users' => $em->getRepository(User::class)->findAll(),
            'action' => 'Modifier',
        ]);
    }

    #[Route('/{id}', name: 'admin_tournament_delete', methods: ['POST'])]
    public function delete(Tournament $tournament, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $tournament->getId(), $request->request->get('_token'))) {
            $em->remove($tournament);
            $em->flush();
            $this->addFlash('success', 'Tournoi supprimé.');
        }
        return $this->redirectToRoute('admin_tournament_index');
    }

    private function bind(Tournament $t, Request $r, EntityManagerInterface $em): void
    {
        $d = $r->request;
        $t->setTournamentName($d->get('tournamentName'))
          ->setStartDate(new \DateTime($d->get('startDate')))
          ->setEndDate(new \DateTime($d->get('endDate')))
          ->setLocation($d->get('location') ?: null)
          ->setDescription($d->get('description'))
          ->setMaxParticipants((int) $d->get('maxParticipants'))
          ->setSport($d->get('sport'));
        if ($organizerId = $d->get('organizerId')) {
            $t->setOrganizer($em->getRepository(User::class)->find($organizerId));
        }
        if ($winnerId = $d->get('winnerId')) {
            $t->setWinner($em->getRepository(User::class)->find($winnerId));
        } else {
            $t->setWinner(null);
        }
    }
}
