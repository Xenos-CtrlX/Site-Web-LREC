<?php
declare(strict_types=1);

class NatureEnvoi
{
    private int $id;
    private string $nature;

    public function __construct(
        string $nature,
        int $id = 0
    ) {
        $this->id = $id;
        $this->nature = $nature;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getNature(): string
    {
        return $this->nature;
    }

    public function setNature(string $valeur): void
    {
        $this->nature = $valeur;
    }
}
