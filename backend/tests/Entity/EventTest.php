<?php

namespace App\Tests\Entity;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use PHPUnit\Framework\TestCase;

final class EventTest extends TestCase
{
    private Event $event;

    protected function setUp(): void
    {
        $this->event = new Event('livre', new Era('contes', new Chronicle('ere-x')));
    }

    public function testGamesKeepTheGivenOrder(): void
    {
        $x = new Game('x');
        $uc = new Game('uc');

        $this->event->setGames([$uc, $x]);

        self::assertSame([$uc, $x], $this->event->getGames());
    }

    public function testSettingGamesAgainReplacesThePreviousList(): void
    {
        $x = new Game('x');
        $uc = new Game('uc');
        $dr = new Game('dr');

        $this->event->setGames([$x, $uc]);
        $this->event->setGames([$dr, $x]);

        self::assertSame([$dr, $x], $this->event->getGames());
    }

    public function testSettingGamesAgainReusesExistingLinks(): void
    {
        $x = new Game('x');
        $uc = new Game('uc');
        $this->event->setGames([$x, $uc]);
        $linksBefore = $this->links('eventGames');

        $this->event->setGames([$uc, $x]);
        $linksAfter = $this->links('eventGames');

        self::assertSame($linksBefore[0], $linksAfter[1]);
        self::assertSame($linksBefore[1], $linksAfter[0]);
        self::assertSame(0, $linksAfter[0]->getPosition());
        self::assertSame(1, $linksAfter[1]->getPosition());
    }

    public function testSourcesKeepTheGivenOrder(): void
    {
        $wiki = new Source('wiki');
        $article = new Source('article');

        $this->event->setSources([$article, $wiki]);
        $this->event->setSources([$wiki, $article]);

        self::assertSame([$wiki, $article], $this->event->getSources());
    }

    public function testSettingSourcesAgainReusesExistingLinks(): void
    {
        $wiki = new Source('wiki');
        $this->event->setSources([$wiki]);
        $before = $this->links('eventSources');

        $this->event->setSources([new Source('article'), $wiki]);

        self::assertSame($before[0], $this->links('eventSources')[1]);
    }

    public function testDuplicateAndEmptyGamesAreIgnored(): void
    {
        $x = new Game('x');
        $uc = new Game('uc');

        $this->event->setGames([$x, null, $uc, $x]);

        self::assertSame([$x, $uc], $this->event->getGames());
    }

    /** @return list<object> */
    private function links(string $property): array
    {
        return array_values((new \ReflectionProperty(Event::class, $property))->getValue($this->event)->toArray());
    }
}
