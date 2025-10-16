<?php

namespace App\Entity;

use App\Repository\BatimentBenhajyahiaWajdRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BatimentBenhajyahiaWajdRepository::class)]
class BatimentBenhajyahiaWajd
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbEtage = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateConstruction = null;

    #[ORM\Column(nullable: true)]
    private ?bool $disponible = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNbEtage(): ?int
    {
        return $this->nbEtage;
    }

    public function setNbEtage(?int $nbEtage): static
    {
        $this->nbEtage = $nbEtage;

        return $this;
    }

    public function getDateConstruction(): ?\DateTime
    {
        return $this->dateConstruction;
    }

    public function setDateConstruction(?\DateTime $dateConstruction): static
    {
        $this->dateConstruction = $dateConstruction;

        return $this;
    }

    public function isDisponible(): ?bool
    {
        return $this->disponible;
    }

    public function setDisponible(?bool $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }
}
