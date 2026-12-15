<?php

namespace App\Tests\Import;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use App\Import\DataSet;
use App\Import\EntityBuilder;
use App\Import\InvalidDataException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EntityBuilderTest extends TestCase
{
    public function testBuildsEntitiesInPersistOrder(): void
    {
        $entities = (new EntityBuilder())->build(self::dataSet());

        self::assertSame(
            [Chronicle::class, Chronicle::class, Game::class, Game::class, Source::class, Source::class, Era::class, Event::class, Event::class],
            array_map(get_class(...), $entities),
        );
    }

    public function testPositionsFollowTheFileOrder(): void
    {
        [$ereX, $saga, $x, $uc, $wiki, $article] = (new EntityBuilder())->build(self::dataSet());

        self::assertSame([0, 1], [$ereX->getPosition(), $saga->getPosition()]);
        self::assertSame([0, 1], [$x->getPosition(), $uc->getPosition()]);
        self::assertSame([0, 1], [$wiki->getPosition(), $article->getPosition()]);
    }

    public function testChronicleIsUnpublishedUnlessStated(): void
    {
        [$ereX, $saga] = (new EntityBuilder())->build(self::dataSet());

        self::assertTrue($ereX->isPublished());
        self::assertFalse($saga->isPublished());
    }

    public function testEventIsLinkedToItsEraGamesAndSources(): void
    {
        $entities = (new EntityBuilder())->build(self::dataSet());
        $event = $entities[7];

        self::assertInstanceOf(Event::class, $event);
        self::assertSame('contes', $event->getEra()->getId());
        self::assertSame('ere-x', $event->getEra()->getChronicle()->getId());
        self::assertSame(['uc', 'x'], array_map(fn (Game $g) => $g->getId(), $event->getGames()));
        self::assertSame(['article'], array_map(fn (Source $s) => $s->getId(), $event->getSources()));
        self::assertSame(10, $event->getSortOrder());
        self::assertSame(['Ira'], $event->getCharacters());
        self::assertSame('Une note.', $event->getNote());
        self::assertSame('Récit détaillé.', $event->getDetails());
    }

    public function testOptionalEventFieldsHaveDefaults(): void
    {
        $event = (new EntityBuilder())->build(self::dataSet())[8];

        self::assertSame([], $event->getCharacters());
        self::assertNull($event->getNote());
        self::assertNull($event->getDetails());
        self::assertSame([], $event->getSources());
    }

    /** @return iterable<string, array{callable(array): array, string}> */
    public static function invalidData(): iterable
    {
        yield 'chronique inconnue' => [
            function (array $d) { $d['eras'][0]['chronicle'] = 'nulle-part'; return $d; },
            'Époque contes : chronique inconnue « nulle-part ».',
        ];
        yield 'époque inconnue' => [
            function (array $d) { $d['events'][0]['era'] = 'nulle-part'; return $d; },
            'Événement livre : époque inconnue « nulle-part ».',
        ];
        yield 'jeu inconnu' => [
            function (array $d) { $d['events'][0]['games'] = ['kh3']; return $d; },
            'Événement livre : jeu inconnu « kh3 ».',
        ];
        yield 'source inconnue' => [
            function (array $d) { $d['events'][0]['sources'] = ['blog']; return $d; },
            'Événement livre : source inconnue « blog ».',
        ];
        yield 'champ manquant' => [
            function (array $d) { unset($d['games'][1]['name']); return $d; },
            'jeu uc : champ « name » manquant.',
        ];
        yield 'ordre non entier' => [
            function (array $d) { $d['events'][1]['order'] = '20'; return $d; },
            'Événement unions : « order » doit être un entier.',
        ];
        yield 'ids de jeux qui ne sont pas des chaînes' => [
            function (array $d) { $d['events'][0]['games'] = [['id' => 'x']]; return $d; },
            "événement livre : « games » doit être une liste d'ids.",
        ];
        yield 'couleur invalide' => [
            function (array $d) { $d['games'][0]['color'] = 'red;background:url(x)'; return $d; },
            'Jeu x : couleur invalide',
        ];
        yield 'adresse de source non http' => [
            function (array $d) { $d['sources']['wiki']['url'] = 'javascript:alert(1)'; return $d; },
            "source wiki : l'adresse doit commencer par http:// ou https://.",
        ];
        yield 'adresse de lien de jeu non http' => [
            function (array $d) { $d['games'][0]['sources'][0]['url'] = 'data:text/html,x'; return $d; },
            "lien du jeu x : l'adresse doit commencer par http:// ou https://.",
        ];
        yield 'événement en double' => [
            function (array $d) { $d['events'][1]['id'] = 'livre'; return $d; },
            'Événement en double : « livre ».',
        ];
        yield 'jeu en double' => [
            function (array $d) { $d['games'][1]['id'] = 'x'; return $d; },
            'Jeu en double : « x ».',
        ];
    }

    /** @param callable(array): array $corrupt */
    #[DataProvider('invalidData')]
    public function testInvalidDataIsRejected(callable $corrupt, string $message): void
    {
        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage($message);

        (new EntityBuilder())->build(self::dataSet($corrupt));
    }

    /** @param (callable(array): array)|null $corrupt */
    public static function dataSet(?callable $corrupt = null): DataSet
    {
        $data = [
            'chronicles' => [
                ['id' => 'ere-x', 'name' => "L'ère χ", 'title' => "Chronique de l'ère χ", 'period' => 'Il y a longtemps', 'summary' => 'Résumé.', 'published' => true],
                ['id' => 'saga', 'name' => 'La saga', 'title' => 'Chronique de la saga', 'period' => 'Plus tard', 'summary' => 'Résumé.'],
            ],
            'games' => [
                ['id' => 'x', 'name' => 'Kingdom Hearts χ', 'short' => 'χ', 'platform' => 'Navigateur', 'years' => '2013', 'color' => '#c98a00', 'summary' => 'Jeu.', 'sources' => [['label' => 'Wiki', 'url' => 'https://example.org/x']]],
                ['id' => 'uc', 'name' => 'Unchained χ', 'short' => 'Uχ', 'platform' => 'Mobile', 'years' => '2016', 'color' => '#336699', 'summary' => 'Jeu.'],
            ],
            'eras' => [
                ['id' => 'contes', 'chronicle' => 'ere-x', 'name' => "L'Âge des contes", 'summary' => 'Époque.'],
            ],
            'events' => [
                ['id' => 'livre', 'order' => 10, 'era' => 'contes', 'title' => 'Le livre', 'summary' => 'Résumé.', 'games' => ['uc', 'x'], 'characters' => ['Ira'], 'sources' => ['article'], 'note' => 'Une note.', 'details' => 'Récit détaillé.'],
                ['id' => 'unions', 'order' => 20, 'era' => 'contes', 'title' => 'Les Unions', 'summary' => 'Résumé.', 'games' => ['x'], 'sources' => []],
            ],
            'sources' => [
                'wiki' => ['label' => 'Wiki', 'url' => 'https://example.org/wiki'],
                'article' => ['label' => 'Article', 'url' => 'https://example.org/article'],
            ],
        ];

        if (null !== $corrupt) {
            $data = $corrupt($data);
        }

        return new DataSet($data['chronicles'], $data['games'], $data['eras'], $data['events'], $data['sources']);
    }
}
