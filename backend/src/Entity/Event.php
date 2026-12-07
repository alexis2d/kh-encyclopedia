<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EventRepository::class)]
#[ORM\Index(columns: ['era_id', 'sort_order'])]
class Event
{
    /** Slug unique, sert d'ancre #id côté front. */
    #[ORM\Id]
    #[ORM\Column(length: 128)]
    private string $id;

    /** Ordre dans l'histoire au sein de l'époque (espacé de 10). */
    #[ORM\Column(name: 'sort_order')]
    private int $sortOrder = 0;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Era $era;

    #[ORM\Column(length: 255)]
    private string $title = '';

    #[ORM\Column(type: Types::TEXT)]
    private string $summary = '';

    /** @var list<string> */
    #[ORM\Column(type: Types::JSON)]
    private array $characters = [];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $note = null;

    /**
     * Jeux où l'événement se produit. L'ordre compte : le premier donne sa couleur à l'événement.
     *
     * @var Collection<int, EventGame>
     */
    #[ORM\OneToMany(targetEntity: EventGame::class, mappedBy: 'event', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $eventGames;

    /** @var Collection<int, EventSource> */
    #[ORM\OneToMany(targetEntity: EventSource::class, mappedBy: 'event', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $eventSources;

    public function __construct(string $id, Era $era)
    {
        $this->id = $id;
        $this->era = $era;
        $this->eventGames = new ArrayCollection();
        $this->eventSources = new ArrayCollection();
    }

    public function getId(): string { return $this->id; }

    public function getSortOrder(): int { return $this->sortOrder; }
    public function setSortOrder(int $sortOrder): static { $this->sortOrder = $sortOrder; return $this; }

    public function getEra(): Era { return $this->era; }
    public function setEra(Era $era): static { $this->era = $era; return $this; }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getSummary(): string { return $this->summary; }
    public function setSummary(string $summary): static { $this->summary = $summary; return $this; }

    /** @return list<string> */
    public function getCharacters(): array { return $this->characters; }

    /** @param list<string> $characters */
    public function setCharacters(array $characters): static { $this->characters = $characters; return $this; }

    public function getNote(): ?string { return $this->note; }
    public function setNote(?string $note): static { $this->note = $note; return $this; }

    /** @return list<Game> */
    public function getGames(): array
    {
        return array_values($this->eventGames->map(fn (EventGame $eg) => $eg->getGame())->toArray());
    }

    /** @param list<Game> $games */
    public function setGames(array $games): static
    {
        $existing = [];
        foreach ($this->eventGames as $link) {
            $existing[$link->getGame()->getId()] = $link;
        }
        $this->eventGames->clear();
        foreach (array_values($games) as $i => $game) {
            // Réutilise le lien existant : recréer la même clé (event, game) échouerait au flush,
            // car Doctrine exécute les INSERT avant les DELETE.
            $link = $existing[$game->getId()] ?? new EventGame($this, $game);
            $this->eventGames->add($link->setPosition($i));
        }

        return $this;
    }

    /** @return list<Source> */
    public function getSources(): array
    {
        return array_values($this->eventSources->map(fn (EventSource $es) => $es->getSource())->toArray());
    }

    /** @param list<Source> $sources */
    public function setSources(array $sources): static
    {
        $existing = [];
        foreach ($this->eventSources as $link) {
            $existing[$link->getSource()->getId()] = $link;
        }
        $this->eventSources->clear();
        foreach (array_values($sources) as $i => $source) {
            $link = $existing[$source->getId()] ?? new EventSource($this, $source);
            $this->eventSources->add($link->setPosition($i));
        }

        return $this;
    }
}
