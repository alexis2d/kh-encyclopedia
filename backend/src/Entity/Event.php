<?php

namespace App\Entity;

use App\Repository\EventRepository;
use App\Validator\Slug;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
#[ORM\Index(columns: ['era_id', 'sort_order'])]
#[UniqueEntity('id', message: 'Cet identifiant est déjà pris.')]
class Event
{
    #[ORM\Id]
    #[ORM\Column(length: 128)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 128)]
    #[Assert\Regex(Slug::PATTERN, message: Slug::MESSAGE)]
    private string $id;

    #[ORM\Column(name: 'sort_order')]
    private int $sortOrder = 0;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez une époque.')]
    private ?Era $era;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private string $title = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $summary = '';

    /** @var list<string> */
    #[ORM\Column(type: Types::JSON)]
    #[Assert\All([new Assert\NotBlank(), new Assert\Length(max: 255)])]
    private array $characters = [];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $note = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $details = null;

    /** @var Collection<int, EventGame> */
    #[ORM\OneToMany(targetEntity: EventGame::class, mappedBy: 'event', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $eventGames;

    /** @var Collection<int, EventSource> */
    #[ORM\OneToMany(targetEntity: EventSource::class, mappedBy: 'event', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $eventSources;

    public function __construct(string $id = '', ?Era $era = null)
    {
        $this->id = $id;
        $this->era = $era;
        $this->eventGames = new ArrayCollection();
        $this->eventSources = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->title;
    }

    public function getId(): string { return $this->id; }
    public function setId(string $id): static { $this->id = $id; return $this; }

    public function getSortOrder(): int { return $this->sortOrder; }
    public function setSortOrder(int $sortOrder): static { $this->sortOrder = $sortOrder; return $this; }

    public function getEra(): ?Era { return $this->era; }
    public function setEra(?Era $era): static { $this->era = $era; return $this; }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getSummary(): string { return $this->summary; }
    public function setSummary(string $summary): static { $this->summary = $summary; return $this; }

    /** @return list<string> */
    public function getCharacters(): array { return $this->characters; }

    /** @param list<string> $characters */
    public function setCharacters(array $characters): static { $this->characters = array_values($characters); return $this; }

    public function getNote(): ?string { return $this->note; }
    public function setNote(?string $note): static { $this->note = $note; return $this; }

    public function getDetails(): ?string { return $this->details; }
    public function setDetails(?string $details): static { $this->details = $details; return $this; }

    /** @return list<Game> */
    #[Assert\Count(min: 1, minMessage: 'Choisissez au moins un jeu.')]
    public function getGames(): array
    {
        return array_map(fn (EventGame $link) => $link->getGame(), $this->getGameLinks());
    }

    /** @param iterable<Game|null> $games */
    public function setGames(iterable $games): static
    {
        $existing = [];
        foreach ($this->eventGames as $link) {
            $existing[$link->getGame()->getId()] = $link;
        }
        $this->eventGames->clear();
        foreach (self::distinct($games) as $i => $game) {
            // Doctrine insère avant de supprimer : recréer le même lien violerait la clé primaire.
            $link = $existing[$game->getId()] ?? new EventGame($this, $game);
            $this->eventGames->add($link->setPosition($i));
        }

        return $this;
    }

    /** @return list<EventGame> */
    public function getGameLinks(): array
    {
        return array_values($this->eventGames->toArray());
    }

    /** @return list<Source> */
    public function getSources(): array
    {
        return array_map(fn (EventSource $link) => $link->getSource(), $this->getSourceLinks());
    }

    /** @param iterable<Source|null> $sources */
    public function setSources(iterable $sources): static
    {
        $existing = [];
        foreach ($this->eventSources as $link) {
            $existing[$link->getSource()->getId()] = $link;
        }
        $this->eventSources->clear();
        foreach (self::distinct($sources) as $i => $source) {
            $link = $existing[$source->getId()] ?? new EventSource($this, $source);
            $this->eventSources->add($link->setPosition($i));
        }

        return $this;
    }

    /** @return list<EventSource> */
    public function getSourceLinks(): array
    {
        return array_values($this->eventSources->toArray());
    }

    /**
     * @template T of Game|Source
     *
     * @param iterable<T|null> $items
     *
     * @return list<T>
     */
    private static function distinct(iterable $items): array
    {
        $unique = [];
        foreach ($items as $item) {
            if (null !== $item) {
                $unique[$item->getId()] ??= $item;
            }
        }

        return array_values($unique);
    }
}
