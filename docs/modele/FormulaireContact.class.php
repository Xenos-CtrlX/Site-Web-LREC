<?php
declare(strict_types=1);

class FormulaireContact
{
    private int $formulairesId;
    private string $envoyeur;
    private string $sujet;
    private string $message;

    public function __construct(
        int $formulairesId,
        string $envoyeur,
        string $sujet,
        string $message
    ) {
        $this->formulairesId = $formulairesId;
        $this->envoyeur = $envoyeur;
        $this->sujet = $sujet;
        $this->message = $message;
    }

    public function getFormulairesId(): int
    {
        return $this->formulairesId;
    }

    public function setFormulairesId(int $valeur): void
    {
        $this->formulairesId = $valeur;
    }

    public function getEnvoyeur(): string
    {
        return $this->envoyeur;
    }

    public function setEnvoyeur(string $valeur): void
    {
        $this->envoyeur = $valeur;
    }

    public function getSujet(): string
    {
        return $this->sujet;
    }

    public function setSujet(string $valeur): void
    {
        $this->sujet = $valeur;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $valeur): void
    {
        $this->message = $valeur;
    }
}
