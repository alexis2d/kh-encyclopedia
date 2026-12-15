<?php

namespace App\Import;

final readonly class DataSet
{
    /**
     * @param list<array<string, mixed>>                $chronicles
     * @param list<array<string, mixed>>                $games
     * @param list<array<string, mixed>>                $eras
     * @param list<array<string, mixed>>                $events
     * @param array<string, array<string, mixed>>       $sources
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
