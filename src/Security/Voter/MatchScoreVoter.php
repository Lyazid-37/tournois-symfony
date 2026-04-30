<?php

namespace App\Security\Voter;

use App\Entity\SportMatch;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class MatchScoreVoter extends Voter
{
    public const EDIT_SCORE = 'EDIT_SCORE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::EDIT_SCORE && $subject instanceof SportMatch;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }
        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return true;
        }
        return $subject->getPlayer1()?->getId() === $user->getId()
            || $subject->getPlayer2()?->getId() === $user->getId();
    }
}
