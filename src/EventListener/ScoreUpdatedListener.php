<?php

namespace App\EventListener;

use App\Event\ScoreUpdatedEvent;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: ScoreUpdatedEvent::class)]
class ScoreUpdatedListener
{
    public function __construct(private LoggerInterface $logger) {}

    public function __invoke(ScoreUpdatedEvent $event): void
    {
        $m = $event->match;
        $this->logger->info(sprintf(
            '[NOTIF] Score mis à jour pour le match #%d : %s %d - %d %s (notification envoyée à %s et %s)',
            $m->getId(),
            $m->getPlayer1()->getFirstName(),
            $m->getScorePlayer1() ?? 0,
            $m->getScorePlayer2() ?? 0,
            $m->getPlayer2()->getFirstName(),
            $m->getPlayer1()->getEmailAddress(),
            $m->getPlayer2()->getEmailAddress(),
        ));
    }
}
