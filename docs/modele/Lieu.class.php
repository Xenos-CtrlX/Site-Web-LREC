<?php
declare(strict_types=1);

class Lieu
{
    private int $id;
    private string $lieu;

    public function __construct(
        string $lieu,
        int $id = 0
    ) {
        $this->id = $id;
        $this->lieu = $lieu;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }

    public function setLieu(string $valeur): void
    {
        $this->lieu = $valeur;
    }
}
