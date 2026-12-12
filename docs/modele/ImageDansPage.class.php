<?php
declare(strict_types=1);

class ImageDansPage
{
    private int $pagesId;
    private int $imagesId;
    private int $nbOccurences;

    public function __construct(
        int $pagesId,
        int $imagesId,
        int $nbOccurences
    ) {
        $this->pagesId = $pagesId;
        $this->imagesId = $imagesId;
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

    public function getImagesId(): int
    {
        return $this->imagesId;
    }

    public function setImagesId(int $valeur): void
    {
        $this->imagesId = $valeur;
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
