<?php

namespace App\Tests\Api;

use App\Api\ApiNormalizer;
use App\Api\EventPosition;
use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use PHPUnit\Framework\TestCase;

final class ApiNormalizerTest extends TestCase
{
    private ApiNormalizer $normalizer;
    private Chronicle $chronicle;

    protected function setUp(): void
    {
        $this->normalizer = new ApiNormalizer();
        $this->chronicle = (new Chronicle('ere-x'))
            ->setName("L'ère χ")
            ->setTitle("Chronique de l'ère χ")
            ->setPeriod('Il y a longtemps')
            ->setSummary('Résumé.')
            ->setPublished(true);
    }

    public function testChronicle(): void
    {
        self::assertSame([
            'id' => 'ere-x',
            'name' => "L'ère χ",
            'title' => "Chronique de l'ère χ",
            'period' => 'Il y a longtemps',
            'summary' => 'Résumé.',
            'published' => true,
        ], $this->normalizer->chronicle($this->chronicle));
    }

    public function testChronicleSummaryAddsStatsAndGames(): void
    {
        $data = $this->normalizer->chronicleSummary($this->chronicle, ['eras' => 5, 'events' => 33], ['x', 'uc']);

        self::assertSame('ere-x', $data['id']);
        self::assertSame(['eras' => 5, 'events' => 33], $data['stats']);
        self::assertSame(['x', 'uc'], $data['games']);
    }

    public function testGame(): void
    {
        $game = (new Game('x'))
            ->setName('Kingdom Hearts χ')
            ->setShort('χ')
            ->setPlatform('Navigateur')
            ->setYears('2013 – 2016')
            ->setColor('#c98a00')
            ->setSummary('Jeu.')
            ->setSources([['label' => 'Wiki', 'url' => 'https://example.org']]);

        self::assertSame([
            'id' => 'x',
            'name' => 'Kingdom Hearts χ',
            'short' => 'χ',
            'platform' => 'Navigateur',
            'years' => '2013 – 2016',
            'color' => '#c98a00',
            'summary' => 'Jeu.',
            'sources' => [['label' => 'Wiki', 'url' => 'https://example.org']],
        ], $this->normalizer->game($game));
    }

    public function testEraReferencesItsChronicleById(): void
    {
        $era = (new Era('contes', $this->chronicle))->setName('Les contes')->setSummary('Époque.');

        self::assertSame([
            'id' => 'contes',
            'chronicle' => 'ere-x',
            'name' => 'Les contes',
            'summary' => 'Époque.',
        ], $this->normalizer->era($era));
    }

    public function testEventReferencesGamesAndSourcesByIdInOrder(): void
    {
        $event = (new Event('livre', new Era('contes', $this->chronicle)))
            ->setSortOrder(10)
            ->setTitle('Le livre')
            ->setSummary('Résumé.')
            ->setCharacters(['Ira', 'Invi'])
            ->setGames([new Game('uc'), new Game('x')])
            ->setSources([new Source('wiki')]);

        self::assertSame([
            'id' => 'livre',
            'order' => 10,
            'era' => 'contes',
            'title' => 'Le livre',
            'summary' => 'Résumé.',
            'games' => ['uc', 'x'],
            'characters' => ['Ira', 'Invi'],
            'sources' => ['wiki'],
            'note' => null,
        ], $this->normalizer->event($event));
    }

    public function testEventPageGathersEverythingAboutAnEvent(): void
    {
        $era = (new Era('contes', $this->chronicle))->setName('Les contes');
        $x = (new Game('x'))->setName('Kingdom Hearts χ');
        $wiki = (new Source('wiki'))->setLabel('Wiki')->setUrl('https://example.org');
        $previous = (new Event('avant', $era))->setTitle('Avant');
        $event = (new Event('livre', $era))->setTitle('Le livre')->setDetails('Long récit.')->setGames([$x])->setSources([$wiki]);

        $page = $this->normalizer->eventPage($this->chronicle, new EventPosition($event, 2, 5, $previous, null));

        self::assertSame('ere-x', $page['chronicle']['id']);
        self::assertSame('contes', $page['era']['id']);
        self::assertSame('Long récit.', $page['event']['details']);
        self::assertSame([2, 5], [$page['number'], $page['total']]);
        self::assertSame('Kingdom Hearts χ', $page['games'][0]['name']);
        self::assertSame('https://example.org', $page['sources'][0]['url']);
        self::assertSame(['id' => 'avant', 'title' => 'Avant'], $page['previous']);
        self::assertNull($page['next']);
    }

    public function testEventListDoesNotCarryTheDetails(): void
    {
        $event = (new Event('livre', new Era('contes', $this->chronicle)))->setDetails('Long récit.');

        self::assertArrayNotHasKey('details', $this->normalizer->event($event));
    }

    public function testSource(): void
    {
        $source = (new Source('wiki'))->setLabel('Wiki')->setUrl('https://example.org');

        self::assertSame(
            ['id' => 'wiki', 'label' => 'Wiki', 'url' => 'https://example.org'],
            $this->normalizer->source($source),
        );
    }
}
