<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

// One visit: a panel judging a team. The round is the panel's; where the team sits is on Team.
#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_panel_assignment_panel_team', fields: ['panel', 'team'])]
#[ORM\UniqueConstraint(name: 'uniq_panel_assignment_panel_position', fields: ['panel', 'position'])]
class PanelAssignment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // no cascade: deleting a panel must not take its scores with it
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Panel $panel = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Team $team = null;

    // the order the panel visits its teams in the round: 1, then 2
    #[ORM\Column]
    private ?int $position = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getPanel(): ?Panel
    {
        return $this->panel;
    }

    public function setPanel(?Panel $panel): static
    {
        $this->panel = $panel;

        return $this;
    }

    public function getTeam(): ?Team
    {
        return $this->team;
    }

    public function setTeam(?Team $team): static
    {
        $this->team = $team;

        return $this;
    }
}
