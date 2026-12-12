<?php
declare(strict_types=1);

class FormulaireInscription
{
    private int $formulairesId;
    private string $prenomEnfant;
    private string $nomEnfant;
    private string $infosSupp;

    public function __construct(
        int $formulairesId,
        string $prenomEnfant,
        string $nomEnfant,
        string $infosSupp
    ) {
        $this->formulairesId = $formulairesId;
        $this->prenomEnfant = $prenomEnfant;
        $this->nomEnfant = $nomEnfant;
        $this->infosSupp = $infosSupp;
    }

    public function getFormulairesId(): int
    {
        return $this->formulairesId;
    }

    public function setFormulairesId(int $valeur): void
    {
        $this->formulairesId = $valeur;
    }

    public function getPrenomEnfant(): string
    {
        return $this->prenomEnfant;
    }

    public function setPrenomEnfant(string $valeur): void
    {
        $this->prenomEnfant = $valeur;
    }

    public function getNomEnfant(): string
    {
        return $this->nomEnfant;
    }

    public function setNomEnfant(string $valeur): void
    {
        $this->nomEnfant = $valeur;
    }

    public function getInfosSupp(): string
    {
        return $this->infosSupp;
    }

    public function setInfosSupp(string $valeur): void
    {
        $this->infosSupp = $valeur;
    }
}
