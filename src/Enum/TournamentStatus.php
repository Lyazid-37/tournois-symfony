<?php

namespace App\Enum;

enum TournamentStatus: string
{
    case UPCOMING = 'à venir';
    case IN_PROGRESS = 'en cours';
    case FINISHED = 'terminé';
}

?>