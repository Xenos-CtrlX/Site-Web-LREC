<?php

// Classe représentant l'inscription d'un enfant à une activité.
class Inscription
{
    private int $idInscription;
    private int $idEnfant;
    private int $idActivite;
    private ?string $enfantPrenom;
    private ?string $enfantNom;
    private ?string $nomActivite;
    private ?string $dateActivite;
    private ?string $heure;
    private string $statut;
    private ?string $dateInscription;

    public function __construct(int $idInscription, int $idEnfant, int $idActivite, ?string $enfantPrenom = null, ?string $enfantNom = null, ?string $nomActivite = null, ?string $dateActivite = null, ?string $heure = null, string $statut = 'confirmée', ?string $dateInscription = null)
    {
        $this->idInscription = $idInscription;
        $this->idEnfant = $idEnfant;
        $this->idActivite = $idActivite;
        $this->enfantPrenom = $enfantPrenom;
        $this->enfantNom = $enfantNom;
        $this->nomActivite = $nomActivite;
        $this->dateActivite = $dateActivite;
        $this->heure = $heure;
        $this->statut = $statut;
        $this->dateInscription = $dateInscription;
    }

    public function getIdInscription(): int
    {
        return $this->idInscription;
    }
    public function getIdEnfant(): int
    {
        return $this->idEnfant;
    }
    public function getIdActivite(): int
    {
        return $this->idActivite;
    }
    public function getEnfantPrenom(): ?string
    {
        return $this->enfantPrenom;
    }
    public function getEnfantNom(): ?string
    {
        return $this->enfantNom;
    }
    public function getNomActivite(): ?string
    {
        return $this->nomActivite;
    }
    public function getDateActivite(): ?string
    {
        return $this->dateActivite;
    }
    public function getHeure(): ?string
    {
        return $this->heure;
    }
    public function getStatut(): string
    {
        return $this->statut;
    }
    public function setStatut(string $valeur): void
    {
        $this->statut = $valeur;
    }
    public function getDateInscription(): ?string
    {
        return $this->dateInscription;
    }
    public function setDateInscription(?string $valeur): void
    {
        $this->dateInscription = $valeur;
    }
}
