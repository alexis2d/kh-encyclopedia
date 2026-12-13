<?php

namespace App\Entity;

use App\Repository\ChronicleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Une grande partie de l'histoire (l'ère χ, la saga de Xehanort…), regroupant des époques.
 * L'id sert de slug dans l'URL : /chroniques/{id}.
 */
#[ORM\Entity(repositoryClass: ChronicleRepository::class)]
class Chronicle
{
    #[ORM\Id]
    #[ORM\Column(length: 64)]
    private string $id;

    /** Rang dans l'histoire complète. */
    #[ORM\Column]
    private int $position = 0;

    /** Nom court, pour l'accueil : « L'ère χ ». */
    #[ORM\Column(length: 255)]
    private string $name = '';

    /** Titre de la page : « Chronique de l'ère χ ». */
    #[ORM\Column(length: 255)]
    private string $title = '';

    #[ORM\Column(length: 255)]
    private string $period = '';

    #[ORM\Column(type: Types::TEXT)]
    private string $summary = '';

    /** Faux tant que la chronique n'est pas rédigée : visible sur l'accueil, sans page. */
    #[ORM\Column]
    private bool $published = false;

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function getId(): string { return $this->id; }

    public function getPosition(): int { return $this->position; }
    public function setPosition(int $position): static { $this->position = $position; return $this; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getPeriod(): string { return $this->period; }
    public function setPeriod(string $period): static { $this->period = $period; return $this; }

    public function getSummary(): string { return $this->summary; }
    public function setSummary(string $summary): static { $this->summary = $summary; return $this; }

    public function isPublished(): bool { return $this->published; }
    public function setPublished(bool $published): static { $this->published = $published; return $this; }
}
