<?php
declare(strict_types=1);

class Image
{
    private int $id;
    private string $nom;
    private int $typesFichiersId;
    private int $taille;
    private int $hauteur;
    private int $largeur;

    public function __construct(
        string $nom,
        int $typesFichiersId,
        int $taille,
        int $hauteur,
        int $largeur,
        int $id = 0
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->typesFichiersId = $typesFichiersId;
        $this->taille = $taille;
        $this->hauteur = $hauteur;
        $this->largeur = $largeur;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $valeur): void
    {
        $this->nom = $valeur;
    }

    public function getTypesFichiersId(): int
    {
        return $this->typesFichiersId;
    }

    public function setTypesFichiersId(int $valeur): void
    {
        $this->typesFichiersId = $valeur;
    }

    public function getTaille(): int
    {
        return $this->taille;
    }

    public function setTaille(int $valeur): void
    {
        $this->taille = $valeur;
    }

    public function getHauteur(): int
    {
        return $this->hauteur;
    }

    public function setHauteur(int $valeur): void
    {
        $this->hauteur = $valeur;
    }

    public function getLargeur(): int
    {
        return $this->largeur;
    }

    public function setLargeur(int $valeur): void
    {
        $this->largeur = $valeur;
    }
}
