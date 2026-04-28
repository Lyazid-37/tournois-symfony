<?php

namespace App\Entity;

use App\Repository\SportMatchRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\MatchStatus;
use App\Entity\User;

#[ORM\Entity(repositoryClass: SportMatchRepository::class)]
class SportMatch
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?tournament $tournament = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $player1 = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $player2 = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $matchDate = null;

    #[ORM\Column]
    private ?int $scorePlayer1 = null;

    #[ORM\Column]
    private ?int $scorePlayer2 = null;

    #[ORM\Column(type: 'string', enumType: MatchStatus::class)]
    private MatchStatus $status = MatchStatus::PENDING;

    public function __construct()
    {
        $this->player1 = new ArrayCollection();
        $this->player2 = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTournament(): ?tournament
    {
        return $this->tournament;
    }

    public function setTournament(?tournament $tournament): static
    {
        $this->tournament = $tournament;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getPlayer1(): Collection
    {
        return $this->player1;
    }

    public function addPlayer1(User $player1): static
    {
        if (!$this->player1->contains($player1)) {
            $this->player1->add($player1);
        }

        return $this;
    }

    public function removePlayer1(User $player1): static
    {
        $this->player1->removeElement($player1);

        return $this;
    }

    public function getNo(): ?string
    {
        return $this->no;
    }

    public function setNo(string $no): static
    {
        $this->no = $no;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getPlayer2(): Collection
    {
        return $this->player2;
    }

    public function addPlayer2(User $player2): static
    {
        if (!$this->player2->contains($player2)) {
            $this->player2->add($player2);
        }

        return $this;
    }

    public function removePlayer2(User $player2): static
    {
        $this->player2->removeElement($player2);

        return $this;
    }

    public function getMatchDate(): ?\DateTime
    {
        return $this->matchDate;
    }

    public function setMatchDate(\DateTime $matchDate): static
    {
        $this->matchDate = $matchDate;

        return $this;
    }

    public function getScorePlayer1(): ?int
    {
        return $this->scorePlayer1;
    }

    public function setScorePlayer1(int $scorePlayer1): static
    {
        $this->scorePlayer1 = $scorePlayer1;

        return $this;
    }

    public function getScorePlayer2(): ?int
    {
        return $this->scorePlayer2;
    }

    public function setScorePlayer2(int $scorePlayer2): static
    {
        $this->scorePlayer2 = $scorePlayer2;

        return $this;
    }

    public function getStatus(): MatchStatus
    {
        return $this->status;
    }

    public function setStatus(MatchStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    
}
