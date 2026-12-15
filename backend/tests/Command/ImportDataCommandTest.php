<?php

namespace App\Tests\Command;

use App\Command\ImportDataCommand;
use App\Import\DataImporter;
use App\Import\EntityBuilder;
use App\Import\JsonDataReader;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class ImportDataCommandTest extends TestCase
{
    private const FIXTURES = __DIR__.'/../fixtures/data';

    public function testImportsTheFilesOfTheDataFolder(): void
    {
        $em = $this->entityManager(eventCount: 0);
        $em->expects(self::once())->method('wrapInTransaction')->willReturnCallback(fn (callable $work) => $work());

        $tester = $this->tester($em);

        self::assertSame(Command::SUCCESS, $tester->execute([]));
        self::assertStringContainsString('2 chroniques, 2 jeux, 1 époques, 2 événements et 2 sources importés.', $tester->getDisplay());
    }

    public function testIfEmptySkipsAFilledDatabase(): void
    {
        $em = $this->entityManager(eventCount: 33);
        $em->expects(self::never())->method('wrapInTransaction');

        $tester = $this->tester($em);

        self::assertSame(Command::SUCCESS, $tester->execute(['--if-empty' => true]));
        self::assertStringContainsString('import ignoré', $tester->getDisplay());
    }

    public function testIfEmptyImportsIntoAnEmptyDatabase(): void
    {
        $em = $this->entityManager(eventCount: 0);
        $em->expects(self::once())->method('wrapInTransaction');

        self::assertSame(Command::SUCCESS, $this->tester($em)->execute(['--if-empty' => true]));
    }

    public function testRefusesToOverwriteAFilledDatabase(): void
    {
        $em = $this->entityManager(eventCount: 33);
        $em->expects(self::never())->method('wrapInTransaction');

        $tester = $this->tester($em);

        self::assertSame(Command::FAILURE, $tester->execute([]));
        self::assertStringContainsString('--force', $tester->getDisplay());
    }

    public function testForceOverwritesAFilledDatabase(): void
    {
        $em = $this->entityManager(eventCount: 33);
        $em->expects(self::once())->method('wrapInTransaction');

        self::assertSame(Command::SUCCESS, $this->tester($em)->execute(['--force' => true]));
    }

    private function entityManager(int $eventCount): EntityManagerInterface
    {
        $repository = $this->createStub(EntityRepository::class);
        $repository->method('count')->willReturn($eventCount);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getRepository')->willReturn($repository);
        $em->method('createQuery')->willReturn($this->createStub(Query::class));

        return $em;
    }

    private function tester(EntityManagerInterface $em): CommandTester
    {
        return new CommandTester(new ImportDataCommand(new JsonDataReader(), new DataImporter($em, new EntityBuilder()), self::FIXTURES));
    }
}
