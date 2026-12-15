<?php

namespace App\Import;

/**
 * Contenu brut des fichiers data/*.json.
 */
final readonly class DataSet
{
    /**
     * @param list<array<string, mixed>>                $chronicles
     * @param list<array<string, mixed>>                $games
     * @param list<array<string, mixed>>                $eras
     * @param list<array<string, mixed>>                $events
     * @param array<string, array<string, mixed>>       $sources    indexées par id
     */
    public function __construct(
        public array $chronicles,
        public array $games,
        public array $eras,
        public array $events,
        public array $sources,
    ) {
    }
}
