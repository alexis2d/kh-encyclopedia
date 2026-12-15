<?php

namespace App\Admin;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\EventSource;
use App\Entity\Game;
use App\Entity\Source;
use Doctrine\ORM\EntityManagerInterface;

final class DeletionGuard
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function reasonToKeep(object $entity): ?string
    {
        return match (true) {
            $entity instanceof Chronicle => $this->stillUsed(Era::class, 'chronicle', $entity, 'époque(s) appartiennent encore à cette chronique'),
            $entity instanceof Era => $this->stillUsed(Event::class, 'era', $entity, 'événement(s) appartiennent encore à cette époque'),
            $entity instanceof Game => $this->stillUsed(EventGame::class, 'game', $entity, 'événement(s) se déroulent encore dans ce jeu'),
            $entity instanceof Source => $this->stillUsed(EventSource::class, 'source', $entity, 'événement(s) citent encore cette source'),
            default => null,
        };
    }

    /** @param class-string $class */
    private function stillUsed(string $class, string $field, object $entity, string $message): ?string
    {
        $count = $this->em->getRepository($class)->count([$field => $entity]);

        return $count > 0 ? "$count $message." : null;
    }
}
