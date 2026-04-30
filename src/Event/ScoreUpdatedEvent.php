<?php

namespace App\Event;

use App\Entity\SportMatch;
use Symfony\Contracts\EventDispatcher\Event;

class ScoreUpdatedEvent extends Event
{
    public const NAME = 'app.score_updated';

    public function __construct(public readonly SportMatch $match) {}
}
