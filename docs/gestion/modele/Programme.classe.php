<?php

// Classe représentant un programme proposé par le Centre LREC.
// Les lieux et les statuts sont dans tbl_lieux et tbl_status (voir ProgrammeDAO).
class Programme
{
    private int $id;
    private string $nom;
    private string $description;
    private int $lieuxId;
    private int $statusId;
    private ?string $dateDeDebut;
    private ?string $dateDeFin;

    public function __construct(
        int $id,
        string $nom,
        string $description,
        int $lieuxId,
        int $statusId,
        ?string $dateDeDebut,
        ?string $dateDeFin)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->lieuxId = $lieuxId;
        $this->statusId = $statusId;
        $this->dateDeDebut = $dateDeDebut;
        $this->dateDeFin = $dateDeFin;
    }

    public function getId(): int
    {
        return $this->id;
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
    public function getStatusId(): int
    {
        return $this->statusId;
    }
    public function setStatusId(int $valeur): void
    {
        $this->statusId = $valeur;
    }
    public function getDateDeDebut(): ?string
    {
        return $this->dateDeDebut;
    }
    public function setDateDeDebut(?string $valeur): void
    {
        $this->dateDeDebut = $valeur;
    }
    public function getDateDeFin(): ?string
    {
        return $this->dateDeFin;
    }
    public function setDateDeFin(?string $valeur): void
    {
        $this->dateDeFin = $valeur;
    }
}
