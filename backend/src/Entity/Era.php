<?php

namespace App\Entity;

use App\Repository\EraRepository;
use App\Validator\Slug;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EraRepository::class)]
#[UniqueEntity('id', message: 'Cet identifiant est déjà pris.')]
class Era
{
    #[ORM\Id]
    #[ORM\Column(length: 64)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    #[Assert\Regex(Slug::PATTERN, message: Slug::MESSAGE)]
    private string $id;

    #[ORM\Column]
    private int $position = 0;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez une chronique.')]
    private ?Chronicle $chronicle;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private string $name = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $summary = '';

    public function __construct(string $id = '', ?Chronicle $chronicle = null)
    {
        $this->id = $id;
        $this->chronicle = $chronicle;
    }

    public function __toString(): string
    {
        return $this->name;
    }

    public function getId(): string { return $this->id; }
    public function setId(string $id): static { $this->id = $id; return $this; }

    public function getChronicle(): ?Chronicle { return $this->chronicle; }
    public function setChronicle(?Chronicle $chronicle): static { $this->chronicle = $chronicle; return $this; }

    public function getPosition(): int { return $this->position; }
    public function setPosition(int $position): static { $this->position = $position; return $this; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }

    public function getSummary(): string { return $this->summary; }
    public function setSummary(string $summary): static { $this->summary = $summary; return $this; }
}
