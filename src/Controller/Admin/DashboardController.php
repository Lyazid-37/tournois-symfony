<?php

namespace App\Controller\Admin;

use App\Repository\RegistrationRepository;
use App\Repository\SportMatchRepository;
use App\Repository\TournamentRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard', methods: ['GET'])]
    public function index(
        TournamentRepository $tournaments,
        UserRepository $users,
        RegistrationRepository $registrations,
        SportMatchRepository $matches,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'tournament_count' => $tournaments->count([]),
            'user_count' => $users->count([]),
            'registration_count' => $registrations->count([]),
            'match_count' => $matches->count([]),
        ]);
    }
}
