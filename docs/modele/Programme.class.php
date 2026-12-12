<?php
declare(strict_types=1);

class Programme
{
    private int $id;
    private string $nom;
    private string $description;
    private int $lieuxId;
    private string $dateDeDebut;
    private string $dateDeFin;
    private int $statusId;

    public function __construct(
        string $nom,
        string $description,
        int $lieuxId,
        string $dateDeDebut,
        string $dateDeFin,
        int $statusId,
        int $id = 0
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->lieuxId = $lieuxId;
        $this->dateDeDebut = $dateDeDebut;
        $this->dateDeFin = $dateDeFin;
        $this->statusId = $statusId;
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $valeur): void
    {
        $this->description = $valeur;
    }

    public function getLieuxId(): int
    {
        return $this->lieuxId;
    }

    public function setLieuxId(int $valeur): void
    {
        $this->lieuxId = $valeur;
    }

    public function getDateDeDebut(): string
    {
        return $this->dateDeDebut;
    }

    public function setDateDeDebut(string $valeur): void
    {
        $this->dateDeDebut = $valeur;
    }

    public function getDateDeFin(): string
    {
        return $this->dateDeFin;
    }

    public function setDateDeFin(string $valeur): void
    {
        $this->dateDeFin = $valeur;
    }

    public function getStatusId(): int
    {
        return $this->statusId;
    }

    public function setStatusId(int $valeur): void
    {
        $this->statusId = $valeur;
    }
}
