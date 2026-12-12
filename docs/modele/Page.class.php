<?php
declare(strict_types=1);

class Page
{
    private int $id;
    private string $titre;
    private int $statusId;

    public function __construct(
        string $titre,
        int $statusId,
        int $id = 0
    ) {
        $this->id = $id;
        $this->titre = $titre;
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

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $valeur): void
    {
        $this->titre = $valeur;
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
