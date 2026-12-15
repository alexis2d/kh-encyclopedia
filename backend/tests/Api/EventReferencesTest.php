<?php

namespace App\Tests\Api;

use App\Api\EventReferences;
use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use PHPUnit\Framework\TestCase;

final class EventReferencesTest extends TestCase
{
    private EventReferences $references;
    private Era $era;

    protected function setUp(): void
    {
        $this->references = new EventReferences();
        $this->era = new Era('contes', new Chronicle('ere-x'));
    }

    public function testGamesAreDeduplicatedAndSortedByPosition(): void
    {
        $x = (new Game('x'))->setPosition(0);
        $uc = (new Game('uc'))->setPosition(1);
        $dr = (new Game('dr'))->setPosition(3);

        $events = [
            (new Event('a', $this->era))->setGames([$dr, $x]),
            (new Event('b', $this->era))->setGames([$uc, $x]),
        ];

        self::assertSame([$x, $uc, $dr], $this->references->games($events));
    }

    public function testSourcesAreDeduplicatedAndSortedByPosition(): void
    {
        $wiki = (new Source('wiki'))->setPosition(0);
        $article = (new Source('article'))->setPosition(1);

        $events = [
            (new Event('a', $this->era))->setSources([$article]),
            (new Event('b', $this->era))->setSources([$article, $wiki]),
        ];

        self::assertSame([$wiki, $article], $this->references->sources($events));
    }

    public function testNoEventsGiveNoReferences(): void
    {
        self::assertSame([], $this->references->games([]));
        self::assertSame([], $this->references->sources([]));
    }
}
