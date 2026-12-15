<?php

namespace App\Tests\Import;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\EventSource;
use App\Entity\Game;
use App\Entity\Source;
use App\Import\DataImporter;
use App\Import\EntityBuilder;
use App\Import\InvalidDataException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;
use PHPUnit\Framework\TestCase;

final class DataImporterTest extends TestCase
{
    public function testImportClearsEveryTableThenPersistsTheNewEntities(): void
    {
        $deleted = [];
        $persisted = [];

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('wrapInTransaction')->willReturnCallback(fn (callable $work) => $work());
        $em->method('createQuery')->willReturnCallback(function (string $dql) use (&$deleted) {
            $deleted[] = $dql;

            return $this->createStub(Query::class);
        });
        $em->method('persist')->willReturnCallback(function (object $entity) use (&$persisted): void {
            $persisted[] = $entity;
        });

        (new DataImporter($em, new EntityBuilder()))->import(EntityBuilderTest::dataSet());

        self::assertSame(array_map(fn (string $class) => "DELETE FROM $class x", [
            EventGame::class, EventSource::class, Event::class, Era::class, Chronicle::class, Game::class, Source::class,
        ]), $deleted);
        self::assertCount(9, $persisted);
    }

    public function testInvalidDataLeavesTheDatabaseUntouched(): void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('wrapInTransaction');

        $invalid = EntityBuilderTest::dataSet(function (array $d) {
            $d['events'][0]['games'] = ['inconnu'];

            return $d;
        });

        $this->expectException(InvalidDataException::class);

        (new DataImporter($em, new EntityBuilder()))->import($invalid);
    }

    public function testDatabaseIsEmptyWhenItHasNoEvent(): void
    {
        self::assertTrue($this->importerWithEventCount(0)->isDatabaseEmpty());
        self::assertFalse($this->importerWithEventCount(33)->isDatabaseEmpty());
    }

    private function importerWithEventCount(int $count): DataImporter
    {
        $repository = $this->createStub(EntityRepository::class);
        $repository->method('count')->willReturn($count);

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repository);

        return new DataImporter($em, new EntityBuilder());
    }
}
