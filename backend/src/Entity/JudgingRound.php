<?php

namespace App\Entity;

use App\Enum\JudgingGroup;
use Doctrine\ORM\Mapping as ORM;

// One 15-minute round. Each pair of judges visits two teams in it.
#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_judging_round_hackathon_number', fields: ['hackathon', 'number'])]
class JudgingRound
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Hackathon $hackathon = null;

    #[ORM\Column]
    private ?int $number = null;

    #[ORM\Column(length: 64)]
    private ?string $name = null;

    // which half of the teams this round judges
    #[ORM\Column(length: 1, enumType: JudgingGroup::class)]
    private ?JudgingGroup $teamGroup = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumber(): ?int
    {
        return $this->number;
    }

    public function setNumber(int $number): static
    {
        $this->number = $number;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getTeamGroup(): ?JudgingGroup
    {
        return $this->teamGroup;
    }

    public function setTeamGroup(JudgingGroup $teamGroup): static
    {
        $this->teamGroup = $teamGroup;

        return $this;
    }

    public function getHackathon(): ?Hackathon
    {
        return $this->hackathon;
    }

    public function setHackathon(?Hackathon $hackathon): static
    {
        $this->hackathon = $hackathon;

        return $this;
    }
}
