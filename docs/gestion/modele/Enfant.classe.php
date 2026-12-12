<?php

// Classe représentant un enfant inscrit au Centre LREC.
class Enfant
{
    private int $idEnfant;
    private string $prenom;
    private string $nom;
    private int $idUtilisateur;
    private ?string $parentPrenom;
    private ?string $parentNom;

    public function __construct(int $idEnfant, string $prenom, string $nom, int $idUtilisateur, ?string $parentPrenom = null, ?string $parentNom = null)
    {
        $this->idEnfant = $idEnfant;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->idUtilisateur = $idUtilisateur;
        $this->parentPrenom = $parentPrenom;
        $this->parentNom = $parentNom;
    }

    public function getIdEnfant(): int
    {
        return $this->idEnfant;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function setPrenom(string $valeur): void
    {
        $this->prenom = $valeur;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function setNom(string $valeur): void
    {
        $this->nom = $valeur;
    }
    public function getIdUtilisateur(): int
    {
        return $this->idUtilisateur;
    }
    public function getParentPrenom(): ?string
    {
        return $this->parentPrenom;
    }
    public function getParentNom(): ?string
    {
        return $this->parentNom;
    }
}
