<?php

namespace App\Event;

use App\Entity\Tournament;
use App\Entity\User;
use Symfony\Contracts\EventDispatcher\Event;

class TournamentWonEvent extends Event
{
    public const NAME = 'app.tournament_won';

    public function __construct(
        public readonly Tournament $tournament,
        public readonly User $winner,
    ) {}
}
