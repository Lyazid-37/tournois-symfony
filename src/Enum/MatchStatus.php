<?php

namespace App\Enum;

enum MatchStatus: string
{
    case PENDING = 'en attente';
    case IN_PROGRESS = 'en cours';
    case FINISHED = 'terminé';
}

?>