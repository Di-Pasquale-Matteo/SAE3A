<?php

namespace App\Jicursum\Modele\DataObject;

class AgregationEtudiant {
    private Agregation $agregation;
    private float $note;
    private bool $estVide;
    private int $nbRessourcesManquante;

    public function __construct(Agregation $agregation, float $note,bool $estVide, int $nbRessourcesManquante) {
        $this->agregation = $agregation;
        $this->note = $note;
        $this->estVide = $estVide;
        $this->nbRessourcesManquante = $nbRessourcesManquante;
    }

    public function getNumeroAgregation(): String{
        return $this->agregation->getNumero();
    }

    public function getNomAgregation(): String{
        return $this->agregation->getNom();
    }

    public function getNote(): float{
        return $this->note;
    }

    public function getNbRessourcesManquante(): int{
        return $this->nbRessourcesManquante;
    }

    public function estComplet(): bool
    {
        return $this->nbRessourcesManquante==0;
    }

    /**
     * @return bool
     */
    public function estVide(): bool
    {
        return $this->estVide;
    }
}
