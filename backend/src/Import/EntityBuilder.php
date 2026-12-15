<?php

namespace App\Import;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;

/**
 * Transforme un DataSet en entités liées entre elles, en vérifiant les références.
 */
final class EntityBuilder
{
    /**
     * @return list<Chronicle|Game|Source|Era|Event> dans l'ordre où les persister
     */
    public function build(DataSet $data): array
    {
        $chronicles = $this->chronicles($data->chronicles);
        $games = $this->games($data->games);
        $sources = $this->sources($data->sources);
        $eras = $this->eras($data->eras, $chronicles);
        $events = $this->events($data->events, $eras, $games, $sources);

        return [...array_values($chronicles), ...array_values($games), ...array_values($sources), ...array_values($eras), ...$events];
    }

    /** @return array<string, Chronicle> */
    private function chronicles(array $rows): array
    {
        $chronicles = [];
        foreach ($rows as $i => $row) {
            $id = $this->string($row, 'id', "chronique n°$i");
            $chronicles[$this->unique($id, $chronicles, 'Chronique')] = (new Chronicle($id))
                ->setPosition($i)
                ->setName($this->string($row, 'name', "chronique $id"))
                ->setTitle($this->string($row, 'title', "chronique $id"))
                ->setPeriod($this->string($row, 'period', "chronique $id"))
                ->setSummary($this->string($row, 'summary', "chronique $id"))
                ->setPublished(true === ($row['published'] ?? false));
        }

        return $chronicles;
    }

    /** @return array<string, Game> */
    private function games(array $rows): array
    {
        $games = [];
        foreach ($rows as $i => $row) {
            $id = $this->string($row, 'id', "jeu n°$i");
            $color = $this->string($row, 'color', "jeu $id");
            if (!preg_match('/^#[0-9a-f]{6}$/i', $color)) {
                throw new InvalidDataException("Jeu $id : couleur invalide « $color ».");
            }

            $links = [];
            foreach ($row['sources'] ?? [] as $link) {
                $links[] = [
                    'label' => $this->string($link, 'label', "lien du jeu $id"),
                    'url' => $this->url($link, "lien du jeu $id"),
                ];
            }

            $games[$this->unique($id, $games, 'Jeu')] = (new Game($id))
                ->setPosition($i)
                ->setName($this->string($row, 'name', "jeu $id"))
                ->setShort($this->string($row, 'short', "jeu $id"))
                ->setPlatform($this->string($row, 'platform', "jeu $id"))
                ->setYears($this->string($row, 'years', "jeu $id"))
                ->setColor($color)
                ->setSummary($this->string($row, 'summary', "jeu $id"))
                ->setSources($links);
        }

        return $games;
    }

    /** @return array<string, Source> */
    private function sources(array $rows): array
    {
        $sources = [];
        $position = 0;
        foreach ($rows as $id => $row) {
            $id = (string) $id;
            $sources[$id] = (new Source($id))
                ->setPosition($position++)
                ->setLabel($this->string($row, 'label', "source $id"))
                ->setUrl($this->url($row, "source $id"));
        }

        return $sources;
    }

    /**
     * @param array<string, Chronicle> $chronicles
     *
     * @return array<string, Era>
     */
    private function eras(array $rows, array $chronicles): array
    {
        $eras = [];
        foreach ($rows as $i => $row) {
            $id = $this->string($row, 'id', "époque n°$i");
            $chronicleId = $this->string($row, 'chronicle', "époque $id");
            $chronicle = $chronicles[$chronicleId] ?? throw new InvalidDataException("Époque $id : chronique inconnue « $chronicleId ».");

            $eras[$this->unique($id, $eras, 'Époque')] = (new Era($id, $chronicle))
                ->setPosition($i)
                ->setName($this->string($row, 'name', "époque $id"))
                ->setSummary($this->string($row, 'summary', "époque $id"));
        }

        return $eras;
    }

    /**
     * @param array<string, Era>    $eras
     * @param array<string, Game>   $games
     * @param array<string, Source> $sources
     *
     * @return list<Event>
     */
    private function events(array $rows, array $eras, array $games, array $sources): array
    {
        $events = [];
        foreach ($rows as $i => $row) {
            $id = $this->string($row, 'id', "événement n°$i");
            $eraId = $this->string($row, 'era', "événement $id");
            $era = $eras[$eraId] ?? throw new InvalidDataException("Événement $id : époque inconnue « $eraId ».");

            if (!\is_int($row['order'] ?? null)) {
                throw new InvalidDataException("Événement $id : « order » doit être un entier.");
            }

            $events[$this->unique($id, $events, 'Événement')] = (new Event($id, $era))
                ->setSortOrder($row['order'])
                ->setTitle($this->string($row, 'title', "événement $id"))
                ->setSummary($this->string($row, 'summary', "événement $id"))
                ->setCharacters(array_values(array_map(strval(...), $row['characters'] ?? [])))
                ->setNote(isset($row['note']) ? (string) $row['note'] : null)
                ->setGames(array_map(
                    fn (string $ref) => $games[$ref] ?? throw new InvalidDataException("Événement $id : jeu inconnu « $ref »."),
                    $this->list($row, 'games', "événement $id"),
                ))
                ->setSources(array_map(
                    fn (string $ref) => $sources[$ref] ?? throw new InvalidDataException("Événement $id : source inconnue « $ref »."),
                    $this->list($row, 'sources', "événement $id"),
                ));
        }

        return array_values($events);
    }

    private function string(mixed $row, string $key, string $context): string
    {
        if (!\is_array($row) || !\is_string($row[$key] ?? null)) {
            throw new InvalidDataException($context." : champ « $key » manquant.");
        }

        return $row[$key];
    }

    /** @return list<string> */
    private function list(array $row, string $key, string $context): array
    {
        $values = $row[$key] ?? [];
        if (!\is_array($values) || array_filter($values, fn ($v) => !\is_string($v))) {
            throw new InvalidDataException($context." : « $key » doit être une liste d'ids.");
        }

        return array_values($values);
    }

    private function url(mixed $row, string $context): string
    {
        $url = $this->string($row, 'url', $context);
        if (!preg_match('#^https?://#i', $url)) {
            throw new InvalidDataException($context." : l'adresse doit commencer par http:// ou https://.");
        }

        return $url;
    }

    private function unique(string $id, array $seen, string $kind): string
    {
        if (isset($seen[$id])) {
            throw new InvalidDataException("$kind en double : « $id ».");
        }

        return $id;
    }
}
