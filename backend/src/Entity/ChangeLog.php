<?php

namespace App\Entity;

use App\Repository\ChangeLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChangeLogRepository::class, readOnly: true)]
#[ORM\Index(columns: ['entity_type', 'entity_id'])]
#[ORM\Index(columns: ['occurred_at'])]
class ChangeLog
{
    public const CREATE = 'create';
    public const UPDATE = 'update';
    public const DELETE = 'delete';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private \DateTimeImmutable $occurredAt;

    /**
     * @param array<string, array{old: mixed, new: mixed}> $changes
     */
    public function __construct(
        #[ORM\Column(length: 180)]
        private string $author,

        #[ORM\Column(length: 16)]
        private string $action,

        #[ORM\Column(length: 32)]
        private string $entityType,

        #[ORM\Column(length: 128)]
        private string $entityId,

        #[ORM\Column(length: 255)]
        private string $entityLabel,

        #[ORM\Column(type: Types::JSON)]
        private array $changes,

        ?\DateTimeImmutable $occurredAt = null,
    ) {
        $this->occurredAt = $occurredAt ?? new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getOccurredAt(): \DateTimeImmutable { return $this->occurredAt; }
    public function getAuthor(): string { return $this->author; }
    public function getAction(): string { return $this->action; }
    public function getEntityType(): string { return $this->entityType; }
    public function getEntityId(): string { return $this->entityId; }
    public function getEntityLabel(): string { return $this->entityLabel; }

    /** @return array<string, array{old: mixed, new: mixed}> */
    public function getChanges(): array { return $this->changes; }
}
