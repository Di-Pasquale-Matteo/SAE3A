<?php

namespace App\Jicursum\Modele\DataObject;

class Regroupement extends AbstractDataObject{

    private String $numero;
    private ?string $nom;

    public function __construct($numero, $nom){
        $this->numero = $numero;
        $this->nom = $nom;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): void
    {
        $this->numero = $numero;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

}