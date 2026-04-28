<?php

namespace App\Enum;

enum RegistrationStatus: string
{
    case PENDING = 'en attente';
    case CONFIRMED = 'confirmée';
}

?>