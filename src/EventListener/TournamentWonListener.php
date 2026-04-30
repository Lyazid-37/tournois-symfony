<?php

namespace App\EventListener;

use App\Event\TournamentWonEvent;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: TournamentWonEvent::class)]
class TournamentWonListener
{
    public function __construct(private LoggerInterface $logger) {}

    public function __invoke(TournamentWonEvent $event): void
    {
        $this->logger->info(sprintf(
            '[NOTIF] Tournoi "%s" remporté par %s %s (%s) — notification envoyée.',
            $event->tournament->getTournamentName(),
            $event->winner->getFirstName(),
            $event->winner->getLastName(),
            $event->winner->getEmailAddress(),
        ));
    }
}
