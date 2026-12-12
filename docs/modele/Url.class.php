<?php
declare(strict_types=1);

class Url
{
    private int $id;
    private string $url;
    private string $destination;

    public function __construct(
        string $url,
        string $destination,
        int $id = 0
    ) {
        $this->id = $id;
        $this->url = $url;
        $this->destination = $destination;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $valeur): void
    {
        $this->url = $valeur;
    }

    public function getDestination(): string
    {
        return $this->destination;
    }

    public function setDestination(string $valeur): void
    {
        $this->destination = $valeur;
    }
}
