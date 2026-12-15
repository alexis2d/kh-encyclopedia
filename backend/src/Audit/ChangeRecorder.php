<?php

namespace App\Audit;

use App\Entity\ChangeLog;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\EventSource;
use App\Entity\OrderedLink;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\Events;
use Doctrine\ORM\UnitOfWork;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Enregistre dans ChangeLog chaque création, modification ou suppression faite par un utilisateur connecté.
 */
#[AsDoctrineListener(event: Events::onFlush)]
final class ChangeRecorder
{
    private const LINK_FIELDS = ['games' => EventGame::class, 'sources' => EventSource::class];

    public function __construct(
        private readonly Security $security,
        private readonly AuditedEntities $audited,
        private readonly ValueNormalizer $values,
        private readonly LinkHistory $links,
    ) {
    }

    public function onFlush(OnFlushEventArgs $args): void
    {
        $author = $this->security->getUser()?->getUserIdentifier();
        if (null === $author) {
            return;
        }

        $em = $args->getObjectManager();
        $uow = $em->getUnitOfWork();
        $entries = [];

        foreach ($uow->getScheduledEntityInsertions() as $entity) {
            if ($this->audited->typeOf($entity)) {
                $entries[spl_object_id($entity)] = [$entity, ChangeLog::CREATE, $this->fromChangeSet($uow->getEntityChangeSet($entity))];
            }
        }
        foreach ($uow->getScheduledEntityUpdates() as $entity) {
            if ($this->audited->typeOf($entity) && $changes = $this->fromChangeSet($uow->getEntityChangeSet($entity))) {
                $entries[spl_object_id($entity)] = [$entity, ChangeLog::UPDATE, $changes];
            }
        }
        foreach ($uow->getScheduledEntityDeletions() as $entity) {
            if ($this->audited->typeOf($entity)) {
                $entries[spl_object_id($entity)] = [$entity, ChangeLog::DELETE, $this->snapshot($em, $entity)];
            }
        }

        foreach ($this->eventsWithChangedLinks($uow) as $event) {
            $key = spl_object_id($event);
            if (ChangeLog::DELETE === ($entries[$key][1] ?? null)) {
                continue;
            }
            foreach ($this->linkChanges($uow, $event, ChangeLog::CREATE === ($entries[$key][1] ?? null)) as $field => $change) {
                $entries[$key] ??= [$event, ChangeLog::UPDATE, []];
                $entries[$key][2][$field] = $change;
            }
        }

        $metadata = $em->getClassMetadata(ChangeLog::class);
        foreach ($entries as [$entity, $action, $changes]) {
            $log = new ChangeLog(
                $author,
                $action,
                $this->audited->typeOf($entity),
                (string) $entity->getId(),
                $this->audited->labelOf($entity),
                $changes,
            );
            $em->persist($log);
            $uow->computeChangeSet($metadata, $log);
        }
    }

    /**
     * @param array<string, array{0: mixed, 1: mixed}> $changeSet
     *
     * @return array<string, array{old: mixed, new: mixed}>
     */
    private function fromChangeSet(array $changeSet): array
    {
        $changes = [];
        foreach ($changeSet as $field => [$old, $new]) {
            $old = $this->values->normalize($old);
            $new = $this->values->normalize($new);
            if ($old !== $new) {
                $changes[$field] = ['old' => $old, 'new' => $new];
            }
        }

        return $changes;
    }

    /** @return array<string, array{old: mixed, new: mixed}> */
    private function snapshot(EntityManagerInterface $em, object $entity): array
    {
        $metadata = $em->getClassMetadata($entity::class);
        $changes = [];
        foreach ($metadata->getFieldNames() as $field) {
            $changes[$field] = ['old' => $this->values->normalize($metadata->getFieldValue($entity, $field)), 'new' => null];
        }
        foreach ($metadata->getAssociationNames() as $field) {
            if ($metadata->isSingleValuedAssociation($field)) {
                $changes[$field] = ['old' => $this->values->normalize($metadata->getFieldValue($entity, $field)), 'new' => null];
            }
        }
        if ($entity instanceof Event) {
            $changes['games'] = ['old' => $this->links->after($entity->getGameLinks()), 'new' => null];
            $changes['sources'] = ['old' => $this->links->after($entity->getSourceLinks()), 'new' => null];
        }

        return $changes;
    }

    /** @return array<int, Event> */
    private function eventsWithChangedLinks(UnitOfWork $uow): array
    {
        $events = [];
        foreach ([$uow->getScheduledEntityInsertions(), $uow->getScheduledEntityUpdates(), $uow->getScheduledEntityDeletions()] as $scheduled) {
            foreach ($scheduled as $entity) {
                if ($entity instanceof OrderedLink) {
                    $events[spl_object_id($entity->getEvent())] = $entity->getEvent();
                }
            }
        }

        return $events;
    }

    /** @return array<string, array{old: mixed, new: mixed}> */
    private function linkChanges(UnitOfWork $uow, Event $event, bool $isNew): array
    {
        $changes = [];
        foreach (self::LINK_FIELDS as $field => $class) {
            $current = 'games' === $field ? $event->getGameLinks() : $event->getSourceLinks();
            $ofEvent = fn (array $scheduled) => array_values(array_filter(
                $scheduled,
                fn (object $link) => $link instanceof $class && $link->getEvent() === $event,
            ));

            $before = $this->links->before(
                $current,
                $ofEvent($uow->getScheduledEntityInsertions()),
                $ofEvent($uow->getScheduledEntityDeletions()),
                fn (OrderedLink $link) => $uow->getEntityChangeSet($link)['position'][0] ?? $link->getPosition(),
            );
            $after = $this->links->after($current);

            if ($before !== $after) {
                $changes[$field] = ['old' => $isNew ? null : $before, 'new' => $after];
            }
        }

        return $changes;
    }
}
