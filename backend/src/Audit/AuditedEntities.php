<?php

namespace App\Audit;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;

final class AuditedEntities
{
    public const TYPES = [
        Chronicle::class => 'chronicle',
        Era::class => 'era',
        Event::class => 'event',
        Game::class => 'game',
        Source::class => 'source',
    ];

    public const LABELS = [
        'chronicle' => 'Chronique',
        'era' => 'Époque',
        'event' => 'Événement',
        'game' => 'Jeu',
        'source' => 'Source',
    ];

    public function typeOf(object $entity): ?string
    {
        foreach (self::TYPES as $class => $type) {
            if ($entity instanceof $class) {
                return $type;
            }
        }

        return null;
    }

    public function labelOf(object $entity): string
    {
        return mb_substr((string) $entity, 0, 255);
    }
}
