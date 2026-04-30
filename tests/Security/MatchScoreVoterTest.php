<?php

namespace App\Tests\Security;

use App\Entity\SportMatch;
use App\Entity\User;
use App\Security\Voter\MatchScoreVoter;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

class MatchScoreVoterTest extends TestCase
{
    private function makeUser(int $id, array $roles = []): User
    {
        $u = new User();
        $r = new \ReflectionProperty(User::class, 'id');
        $r->setValue($u, $id);
        $u->setRoles($roles);
        return $u;
    }

    private function token(?User $u): TokenInterface
    {
        $t = $this->createMock(TokenInterface::class);
        $t->method('getUser')->willReturn($u);
        return $t;
    }

    public function testPlayer1CanEditScore(): void
    {
        $p1 = $this->makeUser(1); $p2 = $this->makeUser(2);
        $m = (new SportMatch())->setPlayer1($p1)->setPlayer2($p2);
        $voter = new MatchScoreVoter();
        $this->assertSame(VoterInterface::ACCESS_GRANTED,
            $voter->vote($this->token($p1), $m, [MatchScoreVoter::EDIT_SCORE]));
    }

    public function testStrangerCannotEditScore(): void
    {
        $p1 = $this->makeUser(1); $p2 = $this->makeUser(2); $other = $this->makeUser(99);
        $m = (new SportMatch())->setPlayer1($p1)->setPlayer2($p2);
        $voter = new MatchScoreVoter();
        $this->assertSame(VoterInterface::ACCESS_DENIED,
            $voter->vote($this->token($other), $m, [MatchScoreVoter::EDIT_SCORE]));
    }

    public function testAdminCanEditScore(): void
    {
        $p1 = $this->makeUser(1); $p2 = $this->makeUser(2);
        $admin = $this->makeUser(50, ['ROLE_ADMIN']);
        $m = (new SportMatch())->setPlayer1($p1)->setPlayer2($p2);
        $voter = new MatchScoreVoter();
        $this->assertSame(VoterInterface::ACCESS_GRANTED,
            $voter->vote($this->token($admin), $m, [MatchScoreVoter::EDIT_SCORE]));
    }
}
