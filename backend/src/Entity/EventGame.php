<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/** Lien ordonné événement ↔ jeu (table event_game). */
#[ORM\Entity]
class EventGame
{
    public function __construct(
        #[ORM\Id]
        #[ORM\ManyToOne(inversedBy: 'eventGames')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Event $event,

        #[ORM\Id]
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Game $game,

        #[ORM\Column]
        private int $position = 0,
    ) {
    }

    public function getEvent(): Event { return $this->event; }
    public function getGame(): Game { return $this->game; }
    public function getPosition(): int { return $this->position; }
    public function setPosition(int $position): static { $this->position = $position; return $this; }
}
