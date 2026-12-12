<?php
declare(strict_types=1);

class Formulaire
{
    private int $id;
    private int $naturesEnvoisId;
    private ?int $emailsId;
    private ?int $telephonesId;
    private string $dateEnvoi;

    public function __construct(
        int $naturesEnvoisId,
        ?int $emailsId,
        ?int $telephonesId,
        string $dateEnvoi,
        int $id = 0
    ) {
        $this->id = $id;
        $this->naturesEnvoisId = $naturesEnvoisId;
        $this->emailsId = $emailsId;
        $this->telephonesId = $telephonesId;
        $this->dateEnvoi = $dateEnvoi;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $valeur): void
    {
        $this->id = $valeur;
    }

    public function getNaturesEnvoisId(): int
    {
        return $this->naturesEnvoisId;
    }

    public function setNaturesEnvoisId(int $valeur): void
    {
        $this->naturesEnvoisId = $valeur;
    }

    public function getEmailsId(): ?int
    {
        return $this->emailsId;
    }

    public function setEmailsId(?int $valeur): void
    {
        $this->emailsId = $valeur;
    }

    public function getTelephonesId(): ?int
    {
        return $this->telephonesId;
    }

    public function setTelephonesId(?int $valeur): void
    {
        $this->telephonesId = $valeur;
    }

    public function getDateEnvoi(): string
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(string $valeur): void
    {
        $this->dateEnvoi = $valeur;
    }
}
