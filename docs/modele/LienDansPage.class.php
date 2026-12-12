<?php
declare(strict_types=1);

class LienDansPage
{
    private int $pagesId;
    private int $urlsId;
    private int $nbOccurences;

    public function __construct(
        int $pagesId,
        int $urlsId,
        int $nbOccurences
    ) {
        $this->pagesId = $pagesId;
        $this->urlsId = $urlsId;
        $this->nbOccurences = $nbOccurences;
    }

    public function getPagesId(): int
    {
        return $this->pagesId;
    }

    public function setPagesId(int $valeur): void
    {
        $this->pagesId = $valeur;
    }

    public function getUrlsId(): int
    {
        return $this->urlsId;
    }

    public function setUrlsId(int $valeur): void
    {
        $this->urlsId = $valeur;
    }

    public function getNbOccurences(): int
    {
        return $this->nbOccurences;
    }

    public function setNbOccurences(int $valeur): void
    {
        $this->nbOccurences = $valeur;
    }
}
