<?php
declare(strict_types=1);

class TypeFichier
{
    private int $id;
    private string $type;

    public function __construct(
        string $type,
        int $id = 0
    ) {
        $this->id = $id;
        $this->type = $type;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $valeur): void
    {
        $this->type = $valeur;
    }
}
