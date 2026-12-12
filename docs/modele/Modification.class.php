<?php
declare(strict_types=1);

class Modification
{
    private int $id;
    private int $pagesId;
    private string $tempsModif;

    public function __construct(
        int $pagesId,
        string $tempsModif,
        int $id = 0
    ) {
        $this->id = $id;
        $this->pagesId = $pagesId;
        $this->tempsModif = $tempsModif;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getPagesId(): int
    {
        return $this->pagesId;
    }

    public function setPagesId(int $valeur): void
    {
        $this->pagesId = $valeur;
    }

    public function getTempsModif(): string
    {
        return $this->tempsModif;
    }

    public function setTempsModif(string $valeur): void
    {
        $this->tempsModif = $valeur;
    }
}
