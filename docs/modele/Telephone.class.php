<?php
declare(strict_types=1);

class Telephone
{
    private int $id;
    private string $telephone;

    public function __construct(
        string $telephone,
        int $id = 0
    ) {
        $this->id = $id;
        $this->telephone = $telephone;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $valeur): void
    {
        $this->telephone = $valeur;
    }
}
