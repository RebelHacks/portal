<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

// The judges who visit teams together in one round, normally a pair.
// Pairs are reshuffled every round, so each round has its own panels.
#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_panel_round_name', fields: ['round', 'name'])]
class Panel
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?JudgingRound $round = null;

    #[ORM\Column(length: 64)]
    private ?string $name = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getRound(): ?JudgingRound
    {
        return $this->round;
    }

    public function setRound(?JudgingRound $round): static
    {
        $this->round = $round;

        return $this;
    }
}
