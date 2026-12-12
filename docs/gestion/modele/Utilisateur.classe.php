<?php

// Classe représentant un utilisateur du Centre LREC.
class Utilisateur
{
    private int $idUtilisateur;
    private string $prenom;
    private string $nom;
    private string $email;
    private string $motDePasse;
    private string $role;
    private string $statut;
    private ?string $dateCreation;
    private ?string $telephone;

    public function __construct(int $idUtilisateur, string $prenom, string $nom, string $email, string $motDePasse, string $role = 'utilisateur', string $statut = 'actif', ?string $dateCreation = null, ?string $telephone = null)
    {
        $this->idUtilisateur = $idUtilisateur;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
        $this->statut = $statut;
        $this->dateCreation = $dateCreation;
        $this->telephone = $telephone;
    }

    public function getIdUtilisateur(): int
    {
        return $this->idUtilisateur;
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
    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $valeur): void
    {
        $this->email = $valeur;
    }
    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }
    public function setMotDePasse(string $valeur): void
    {
        $this->motDePasse = $valeur;
    }
    public function getRole(): string
    {
        return $this->role;
    }
    public function setRole(string $valeur): void
    {
        $this->role = $valeur;
    }
    public function getStatut(): string
    {
        return $this->statut;
    }
    public function setStatut(string $valeur): void
    {
        $this->statut = $valeur;
    }
    public function getDateCreation(): ?string
    {
        return $this->dateCreation;
    }
    public function setDateCreation(?string $valeur): void
    {
        $this->dateCreation = $valeur;
    }
    public function getTelephone(): ?string
    {
        return $this->telephone;
    }
    public function setTelephone(?string $valeur): void
    {
        $this->telephone = $valeur;
    }
}
