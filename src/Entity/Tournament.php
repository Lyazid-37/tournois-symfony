<?php

namespace App\Entity;

use App\Repository\TournamentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\TournamentStatus;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TournamentRepository::class)]
class Tournament
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['tournament:read', 'registration:read', 'match:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['tournament:read', 'registration:read', 'match:read'])]
    private ?string $tournamentName = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['tournament:read'])]
    private ?\DateTime $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['tournament:read'])]
    private ?\DateTime $endDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['tournament:read'])]
    private ?string $location = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Groups(['tournament:read'])]
    private ?string $description = null;

    #[ORM\Column]
    #[Assert\Positive]
    #[Groups(['tournament:read'])]
    private ?int $maxParticipants = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['tournament:read'])]
    private ?string $sport = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['tournament:read'])]
    private ?User $organizer = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['tournament:read'])]
    private ?User $winner = null;

    /** @var Collection<int, Registration> */
    #[ORM\OneToMany(mappedBy: 'tournament', targetEntity: Registration::class)]
    private Collection $registrations;

    /** @var Collection<int, SportMatch> */
    #[ORM\OneToMany(mappedBy: 'tournament', targetEntity: SportMatch::class)]
    private Collection $games;

    public function __construct()
    {
        $this->registrations = new ArrayCollection();
        $this->games = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getTournamentName(): ?string { return $this->tournamentName; }
    public function setTournamentName(string $tournamentName): static { $this->tournamentName = $tournamentName; return $this; }

    public function getStartDate(): ?\DateTime { return $this->startDate; }
    public function setStartDate(\DateTime $startDate): static { $this->startDate = $startDate; return $this; }

    public function getEndDate(): ?\DateTime { return $this->endDate; }
    public function setEndDate(\DateTime $endDate): static { $this->endDate = $endDate; return $this; }

    public function getLocation(): ?string { return $this->location; }
    public function setLocation(?string $location): static { $this->location = $location; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }

    public function getMaxParticipants(): ?int { return $this->maxParticipants; }
    public function setMaxParticipants(int $maxParticipants): static { $this->maxParticipants = $maxParticipants; return $this; }

    public function getSport(): ?string { return $this->sport; }
    public function setSport(string $sport): static { $this->sport = $sport; return $this; }

    public function getOrganizer(): ?User { return $this->organizer; }
    public function setOrganizer(?User $organizer): static { $this->organizer = $organizer; return $this; }

    public function getWinner(): ?User { return $this->winner; }
    public function setWinner(?User $winner): static { $this->winner = $winner; return $this; }

    /** @return Collection<int, Registration> */
    public function getRegistrations(): Collection { return $this->registrations; }

    /** @return Collection<int, SportMatch> */
    public function getGames(): Collection { return $this->games; }

    #[Groups(['tournament:read'])]
    public function getStatus(): string
    {
        $now = new \DateTimeImmutable();
        if ($this->startDate && $now < $this->startDate) {
            return TournamentStatus::UPCOMING->value;
        }
        if ($this->endDate && $now > $this->endDate) {
            return TournamentStatus::FINISHED->value;
        }
        return TournamentStatus::IN_PROGRESS->value;
    }
}
