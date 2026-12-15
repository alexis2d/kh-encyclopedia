<?php

namespace App\Import;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\EventSource;
use App\Entity\Game;
use App\Entity\Source;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Remplace tout le contenu de la base par celui d'un DataSet.
 */
final class DataImporter
{
    private const TABLES_IN_DELETE_ORDER = [EventGame::class, EventSource::class, Event::class, Era::class, Chronicle::class, Game::class, Source::class];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly EntityBuilder $builder,
    ) {
    }

    public function isDatabaseEmpty(): bool
    {
        return 0 === $this->em->getRepository(Event::class)->count([]);
    }

    public function import(DataSet $data): void
    {
        $entities = $this->builder->build($data);

        $this->em->wrapInTransaction(function () use ($entities): void {
            foreach (self::TABLES_IN_DELETE_ORDER as $class) {
                $this->em->createQuery("DELETE FROM $class x")->execute();
            }
            foreach ($entities as $entity) {
                $this->em->persist($entity);
            }
        });
    }
}
