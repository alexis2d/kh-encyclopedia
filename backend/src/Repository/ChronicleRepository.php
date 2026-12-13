<?php

namespace App\Repository;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Chronicle> */
class ChronicleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Chronicle::class);
    }

    /**
     * Nombre d'époques et d'événements par chronique.
     *
     * @return array<string, array{eras: int, events: int}>
     */
    public function countsByChronicle(): array
    {
        $rows = $this->getEntityManager()->createQuery(sprintf(
            'SELECT IDENTITY(era.chronicle) AS cid, COUNT(DISTINCT era.id) AS eras, COUNT(DISTINCT e.id) AS events
             FROM %s era LEFT JOIN %s e WITH e.era = era
             GROUP BY era.chronicle',
            Era::class, Event::class,
        ))->getArrayResult();

        $counts = [];
        foreach ($rows as $r) {
            $counts[$r['cid']] = ['eras' => (int) $r['eras'], 'events' => (int) $r['events']];
        }

        return $counts;
    }

    /**
     * Ids des jeux présents dans chaque chronique, dans l'ordre d'affichage des jeux.
     *
     * @return array<string, list<string>>
     */
    public function gameIdsByChronicle(): array
    {
        $rows = $this->getEntityManager()->createQuery(sprintf(
            'SELECT DISTINCT IDENTITY(era.chronicle) AS cid, g.id AS gid, g.position
             FROM %s eg JOIN eg.game g JOIN eg.event e JOIN e.era era
             ORDER BY g.position',
            EventGame::class,
        ))->getArrayResult();

        $ids = [];
        foreach ($rows as $r) {
            $ids[$r['cid']][] = $r['gid'];
        }

        return $ids;
    }
}
