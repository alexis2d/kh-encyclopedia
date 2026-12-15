<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class EventSource implements OrderedLink
{
    public function __construct(
        #[ORM\Id]
        #[ORM\ManyToOne(inversedBy: 'eventSources')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Event $event,

        #[ORM\Id]
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Source $source,

        #[ORM\Column]
        private int $position = 0,
    ) {
    }

    public function getEvent(): Event { return $this->event; }
    public function getSource(): Source { return $this->source; }
    public function getTargetId(): string { return $this->source->getId(); }
    public function getPosition(): int { return $this->position; }
    public function setPosition(int $position): static { $this->position = $position; return $this; }
}
