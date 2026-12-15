<?php

namespace App\Import;

final class JsonDataReader
{
    public function read(string $dir): DataSet
    {
        $dir = rtrim($dir, '/\\');
        $events = $this->readFile("$dir/events.json");

        if (!\is_array($events['eras'] ?? null) || !\is_array($events['events'] ?? null)) {
            throw new InvalidDataException('events.json doit contenir les listes « eras » et « events ».');
        }

        return new DataSet(
            chronicles: array_values($this->readFile("$dir/chronicles.json")),
            games: array_values($this->readFile("$dir/games.json")),
            eras: array_values($events['eras']),
            events: array_values($events['events']),
            sources: $this->readFile("$dir/sources.json"),
        );
    }

    /** @return array<mixed> */
    private function readFile(string $path): array
    {
        if (!is_file($path)) {
            throw new InvalidDataException(\sprintf('Fichier introuvable : %s', basename($path)));
        }

        try {
            $data = json_decode(file_get_contents($path), true, flags: \JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidDataException(\sprintf('%s n\'est pas un JSON valide : %s', basename($path), $e->getMessage()), previous: $e);
        }

        if (!\is_array($data)) {
            throw new InvalidDataException(\sprintf('%s doit contenir un objet ou une liste.', basename($path)));
        }

        return $data;
    }
}
