<?php

declare(strict_types=1);

// Classe représentant une activité proposée par le Centre LREC.
class Activite
{
    private int $idActivite;
    private string $nomActivite;
    private string $lieu;
    private string $statut;
    private ?string $dateDebut;
    private ?string $dateFin;
    private ?string $heure;
    private int $placesMax;
    private string $frequence;

    public function __construct(
        int $idActivite,
        string $nomActivite,
        string $lieu,
        string $statut,
        ?string $dateDebut,
        ?string $dateFin,
        ?string $heure = null,
        int $placesMax = 20,
        string $frequence = '1x par semaine'
    ) {
        $this->idActivite = $idActivite;
        $this->nomActivite = $nomActivite;
        $this->lieu = $lieu;
        $this->statut = $statut;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
        $this->heure = $heure;
        $this->placesMax = $placesMax;
        $this->frequence = $frequence;
    }

    public function getIdActivite(): int
    {
        return $this->idActivite;
    }

    public function getNomActivite(): string
    {
        return $this->nomActivite;
    }

    public function setNomActivite(string $valeur): void
    {
        $this->nomActivite = $valeur;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }

    public function setLieu(string $valeur): void
    {
        $this->lieu = $valeur;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $valeur): void
    {
        $this->statut = $valeur;
    }

    public function getDateDebut(): ?string
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?string $valeur): void
    {
        $this->dateDebut = $valeur;
    }

    public function getDateFin(): ?string
    {
        return $this->dateFin;
    }

    public function setDateFin(?string $valeur): void
    {
        $this->dateFin = $valeur;
    }

    public function getHeure(): ?string
    {
        return $this->heure;
    }

    public function setHeure(?string $valeur): void
    {
        $this->heure = $valeur;
    }

    public function getPlacesMax(): int
    {
        return $this->placesMax;
    }

    public function setPlacesMax(int $valeur): void
    {
        $this->placesMax = $valeur;
    }

    public function getFrequence(): string
    {
        return $this->frequence;
    }

    public function setFrequence(string $valeur): void
    {
        $this->frequence = $valeur;
    }
}