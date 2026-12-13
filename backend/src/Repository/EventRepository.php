<?php

namespace App\Repository;

use App\Entity\Chronicle;
use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Event> */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    /**
     * Tous les événements dans l'ordre de l'histoire : époque, puis ordre interne.
     * Jeux et sources sont chargés dans la même requête.
     *
     * @return list<Event>
     */
    public function findChronological(?Chronicle $chronicle = null): array
    {
        $qb = $this->createQueryBuilder('e');
        if ($chronicle) {
            $qb->andWhere('era.chronicle = :chronicle')->setParameter('chronicle', $chronicle);
        }

        return $qb
            ->addSelect('era', 'eg', 'g', 'es', 's')
            ->innerJoin('e.era', 'era')
            ->leftJoin('e.eventGames', 'eg')
            ->leftJoin('eg.game', 'g')
            ->leftJoin('e.eventSources', 'es')
            ->leftJoin('es.source', 's')
            ->orderBy('era.position', 'ASC')
            ->addOrderBy('e.sortOrder', 'ASC')
            ->addOrderBy('eg.position', 'ASC')
            ->addOrderBy('es.position', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
