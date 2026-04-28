<?php

namespace App\Enum;

enum UserStatus: string
{
    case ACTIVE = 'actif';
    case SUSPENDED = 'suspendu';
    case BANNED = 'banni';
}

?>