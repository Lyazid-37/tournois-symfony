<?php

namespace App\Controller\Admin;

use App\Entity\Registration;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\RegistrationStatus;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/registrations')]
class RegistrationAdminController extends AbstractController
{
    #[Route('', name: 'admin_registration_index', methods: ['GET'])]
    public function index(RegistrationRepository $repo): Response
    {
        return $this->render('admin/registration/index.html.twig', ['registrations' => $repo->findAll()]);
    }

    #[Route('/new', name: 'admin_registration_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $reg = new Registration();
        if ($request->isMethod('POST')) {
            $this->bind($reg, $request, $em);
            $em->persist($reg);
            $em->flush();
            $this->addFlash('success', 'Inscription créée.');
            return $this->redirectToRoute('admin_registration_index');
        }
        return $this->render('admin/registration/form.html.twig', [
            'reg' => $reg,
            'tournaments' => $em->getRepository(Tournament::class)->findAll(),
            'users' => $em->getRepository(User::class)->findAll(),
            'statuses' => RegistrationStatus::cases(),
            'action' => 'Créer',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_registration_edit', methods: ['GET', 'POST'])]
    public function edit(Registration $reg, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $this->bind($reg, $request, $em);
            $em->flush();
            $this->addFlash('success', 'Inscription mise à jour.');
            return $this->redirectToRoute('admin_registration_index');
        }
        return $this->render('admin/registration/form.html.twig', [
            'reg' => $reg,
            'tournaments' => $em->getRepository(Tournament::class)->findAll(),
            'users' => $em->getRepository(User::class)->findAll(),
            'statuses' => RegistrationStatus::cases(),
            'action' => 'Modifier',
        ]);
    }

    #[Route('/{id}', name: 'admin_registration_delete', methods: ['POST'])]
    public function delete(Registration $reg, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $reg->getId(), $request->request->get('_token'))) {
            $em->remove($reg);
            $em->flush();
            $this->addFlash('success', 'Inscription supprimée.');
        }
        return $this->redirectToRoute('admin_registration_index');
    }

    private function bind(Registration $r, Request $req, EntityManagerInterface $em): void
    {
        $d = $req->request;
        $r->setTournament($em->getRepository(Tournament::class)->find($d->get('tournamentId')))
          ->setPlayer($em->getRepository(User::class)->find($d->get('playerId')))
          ->setRegistrationDate(new \DateTime($d->get('registrationDate') ?: 'now'))
          ->setStatus(RegistrationStatus::from($d->get('status')));
    }
}
