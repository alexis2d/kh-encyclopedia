<?php

namespace App\Api;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;

final class ApiNormalizer
{
    public function chronicle(Chronicle $c): array
    {
        return [
            'id' => $c->getId(),
            'name' => $c->getName(),
            'title' => $c->getTitle(),
            'period' => $c->getPeriod(),
            'summary' => $c->getSummary(),
            'published' => $c->isPublished(),
        ];
    }

    /**
     * @param array{eras: int, events: int} $stats
     * @param list<string>                  $gameIds
     */
    public function chronicleSummary(Chronicle $c, array $stats, array $gameIds): array
    {
        return $this->chronicle($c) + ['stats' => $stats, 'games' => $gameIds];
    }

    public function game(Game $g): array
    {
        return [
            'id' => $g->getId(),
            'name' => $g->getName(),
            'short' => $g->getShort(),
            'platform' => $g->getPlatform(),
            'years' => $g->getYears(),
            'color' => $g->getColor(),
            'summary' => $g->getSummary(),
            'sources' => $g->getSources(),
        ];
    }

    public function era(Era $e): array
    {
        return [
            'id' => $e->getId(),
            'chronicle' => $e->getChronicle()?->getId(),
            'name' => $e->getName(),
            'summary' => $e->getSummary(),
        ];
    }

    public function event(Event $e): array
    {
        return [
            'id' => $e->getId(),
            'order' => $e->getSortOrder(),
            'era' => $e->getEra()?->getId(),
            'title' => $e->getTitle(),
            'summary' => $e->getSummary(),
            'games' => array_map(fn (Game $g) => $g->getId(), $e->getGames()),
            'characters' => $e->getCharacters(),
            'sources' => array_map(fn (Source $s) => $s->getId(), $e->getSources()),
            'note' => $e->getNote(),
        ];
    }

    public function eventPage(Chronicle $chronicle, EventPosition $position): array
    {
        $event = $position->event;

        return [
            'chronicle' => $this->chronicle($chronicle),
            'era' => $event->getEra() ? $this->era($event->getEra()) : null,
            'event' => $this->event($event) + ['details' => $event->getDetails()],
            'number' => $position->number,
            'total' => $position->total,
            'games' => array_map($this->game(...), $event->getGames()),
            'sources' => array_map($this->source(...), $event->getSources()),
            'previous' => $this->eventLink($position->previous),
            'next' => $this->eventLink($position->next),
        ];
    }

    private function eventLink(?Event $e): ?array
    {
        return $e ? ['id' => $e->getId(), 'title' => $e->getTitle()] : null;
    }

    public function source(Source $s): array
    {
        return [
            'id' => $s->getId(),
            'label' => $s->getLabel(),
            'url' => $s->getUrl(),
        ];
    }
}
