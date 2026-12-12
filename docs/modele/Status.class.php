<?php
declare(strict_types=1);

class Status
{
    private int $id;
    private string $status;

    public function __construct(
        string $status,
        int $id = 0
    ) {
        $this->id = $id;
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $valeur): void
    {
        $this->status = $valeur;
    }
}
