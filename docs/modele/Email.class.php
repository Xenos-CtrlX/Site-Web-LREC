<?php
declare(strict_types=1);

class Email
{
    private int $id;
    private string $email;

    public function __construct(
        string $email,
        int $id = 0
    ) {
        $this->id = $id;
        $this->email = $email;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $valeur): void
    {
        $this->email = $valeur;
    }
}
