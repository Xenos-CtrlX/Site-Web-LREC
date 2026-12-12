<?php
declare(strict_types=1);

class Inscription
{
    private int $formulairesId;
    private int $programmesId;

    public function __construct(
        int $formulairesId,
        int $programmesId
    ) {
        $this->formulairesId = $formulairesId;
        $this->programmesId = $programmesId;
    }

    public function getFormulairesId(): int
    {
        return $this->formulairesId;
    }

    public function setFormulairesId(int $valeur): void
    {
        $this->formulairesId = $valeur;
    }

    public function getProgrammesId(): int
    {
        return $this->programmesId;
    }

    public function setProgrammesId(int $valeur): void
    {
        $this->programmesId = $valeur;
    }
}
