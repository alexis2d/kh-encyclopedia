<?php

namespace App\Api;

use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;

/**
 * Jeux et sources cités par une liste d'événements, sans doublon, dans leur ordre d'affichage.
 */
final class EventReferences
{
    /**
     * @param iterable<Event> $events
     *
     * @return list<Game>
     */
    public function games(iterable $events): array
    {
        $games = [];
        foreach ($events as $event) {
            foreach ($event->getGames() as $game) {
                $games[$game->getId()] = $game;
            }
        }
        usort($games, fn (Game $a, Game $b) => $a->getPosition() <=> $b->getPosition());

        return $games;
    }

    /**
     * @param iterable<Event> $events
     *
     * @return list<Source>
     */
    public function sources(iterable $events): array
    {
        $sources = [];
        foreach ($events as $event) {
            foreach ($event->getSources() as $source) {
                $sources[$source->getId()] = $source;
            }
        }
        usort($sources, fn (Source $a, Source $b) => $a->getPosition() <=> $b->getPosition());

        return $sources;
    }
}
