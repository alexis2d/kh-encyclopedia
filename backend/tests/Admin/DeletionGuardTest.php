<?php

namespace App\Tests\Admin;

use App\Admin\DeletionGuard;
use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\EventSource;
use App\Entity\Game;
use App\Entity\Source;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DeletionGuardTest extends TestCase
{
    /** @return iterable<string, array{object, class-string, string}> */
    public static function referencedEntities(): iterable
    {
        yield 'chronique avec époques' => [new Chronicle('ere-x'), Era::class, '2 époque(s) appartiennent encore à cette chronique.'];
        yield 'époque avec événements' => [new Era('contes'), Event::class, '2 événement(s) appartiennent encore à cette époque.'];
        yield 'jeu cité' => [new Game('x'), EventGame::class, '2 événement(s) se déroulent encore dans ce jeu.'];
        yield 'source citée' => [new Source('wiki'), EventSource::class, '2 événement(s) citent encore cette source.'];
    }

    /** @param class-string $referencingClass */
    #[DataProvider('referencedEntities')]
    public function testReferencedEntitiesAreKept(object $entity, string $referencingClass, string $reason): void
    {
        self::assertSame($reason, $this->guard($referencingClass, 2)->reasonToKeep($entity));
    }

    /** @return iterable<string, array{object, class-string}> */
    public static function deletableEntities(): iterable
    {
        foreach (self::referencedEntities() as $name => [$entity, $referencingClass]) {
            yield $name => [$entity, $referencingClass];
        }
    }

    /** @param class-string $referencingClass */
    #[DataProvider('deletableEntities')]
    public function testUnreferencedEntitiesCanBeDeleted(object $entity, string $referencingClass): void
    {
        self::assertNull($this->guard($referencingClass, 0)->reasonToKeep($entity));
    }

    public function testEventsCanAlwaysBeDeleted(): void
    {
        self::assertNull($this->guard(Event::class, 5)->reasonToKeep(new Event('livre')));
    }

    /** @param class-string $referencingClass */
    private function guard(string $referencingClass, int $count): DeletionGuard
    {
        $repository = $this->createStub(EntityRepository::class);
        $repository->method('count')->willReturn($count);

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getRepository')->willReturnCallback(
            fn (string $class) => $class === $referencingClass ? $repository : $this->createStub(EntityRepository::class),
        );

        return new DeletionGuard($em);
    }
}
