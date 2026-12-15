<?php

namespace App\Entity;

use App\Repository\GameRepository;
use App\Validator\Slug;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GameRepository::class)]
#[UniqueEntity('id', message: 'Cet identifiant est déjà pris.')]
class Game
{
    #[ORM\Id]
    #[ORM\Column(length: 32)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 32)]
    #[Assert\Regex(Slug::PATTERN, message: Slug::MESSAGE)]
    private string $id;

    #[ORM\Column]
    private int $position = 0;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private string $name = '';

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    private string $short = '';

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private string $platform = '';

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    private string $years = '';

    #[ORM\Column(length: 7)]
    #[Assert\Regex('/^#[0-9a-fA-F]{6}$/', message: 'Couleur attendue au format #rrggbb.')]
    private string $color = '#888888';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $summary = '';

    /** @var list<array{label: string, url: string}> */
    #[ORM\Column(type: Types::JSON)]
    #[Assert\All([
        new Assert\Collection([
            'label' => [new Assert\NotBlank(), new Assert\Length(max: 255)],
            'url' => [new Assert\NotBlank(), new Assert\Url(protocols: ['http', 'https'], requireTld: true)],
        ]),
    ])]
    private array $sources = [];

    public function __construct(string $id = '')
    {
        $this->id = $id;
    }

    public function __toString(): string
    {
        return $this->name;
    }

    public function getId(): string { return $this->id; }
    public function setId(string $id): static { $this->id = $id; return $this; }

    public function getPosition(): int { return $this->position; }
    public function setPosition(int $position): static { $this->position = $position; return $this; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }

    public function getShort(): string { return $this->short; }
    public function setShort(string $short): static { $this->short = $short; return $this; }

    public function getPlatform(): string { return $this->platform; }
    public function setPlatform(string $platform): static { $this->platform = $platform; return $this; }

    public function getYears(): string { return $this->years; }
    public function setYears(string $years): static { $this->years = $years; return $this; }

    public function getColor(): string { return $this->color; }
    public function setColor(string $color): static { $this->color = $color; return $this; }

    public function getSummary(): string { return $this->summary; }
    public function setSummary(string $summary): static { $this->summary = $summary; return $this; }

    /** @return list<array{label: string, url: string}> */
    public function getSources(): array { return $this->sources; }

    /** @param list<array{label: string, url: string}> $sources */
    public function setSources(array $sources): static { $this->sources = array_values($sources); return $this; }
}
