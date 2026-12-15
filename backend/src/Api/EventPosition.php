<?php

namespace App\Api;

use App\Entity\Event;

final readonly class EventPosition
{
    public function __construct(
        public Event $event,
        public int $number,
        public int $total,
        public ?Event $previous,
        public ?Event $next,
    ) {
    }

    /** @param list<Event> $ordered */
    public static function find(array $ordered, string $eventId): ?self
    {
        foreach (array_values($ordered) as $i => $event) {
            if ($event->getId() === $eventId) {
                return new self($event, $i + 1, \count($ordered), $ordered[$i - 1] ?? null, $ordered[$i + 1] ?? null);
            }
        }

        return null;
    }
}
