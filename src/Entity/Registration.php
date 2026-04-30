<?php

namespace App\Entity;

use App\Repository\RegistrationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\RegistrationStatus;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: RegistrationRepository::class)]
class Registration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['registration:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['registration:read'])]
    private ?User $player = null;

    #[ORM\ManyToOne(inversedBy: 'registrations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tournament $tournament = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['registration:read'])]
    private ?\DateTime $registrationDate = null;

    #[ORM\Column(type: 'string', enumType: RegistrationStatus::class)]
    #[Groups(['registration:read'])]
    private RegistrationStatus $status = RegistrationStatus::PENDING;

    public function getId(): ?int { return $this->id; }

    public function getPlayer(): ?User { return $this->player; }
    public function setPlayer(?User $player): static { $this->player = $player; return $this; }

    public function getTournament(): ?Tournament { return $this->tournament; }
    public function setTournament(?Tournament $tournament): static { $this->tournament = $tournament; return $this; }

    public function getRegistrationDate(): ?\DateTime { return $this->registrationDate; }
    public function setRegistrationDate(\DateTime $registrationDate): static { $this->registrationDate = $registrationDate; return $this; }

    public function getStatus(): RegistrationStatus { return $this->status; }
    public function setStatus(RegistrationStatus $status): static { $this->status = $status; return $this; }
}
