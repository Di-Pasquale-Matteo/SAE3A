<?php

namespace App\Jicursum\Modele\DataObject;

class RegroupementAgregation extends Regroupement{
    private float $coefficient;

    public function __construct($numero, $nom, float $coefficient)
    {
        parent::__construct($numero, $nom);
        $this->coefficient = $coefficient;
    }

    public function getCoefficient(): float{
        return $this->coefficient;
    }
}