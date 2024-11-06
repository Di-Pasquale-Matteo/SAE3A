<?php

namespace App\Jicursum\Modele\DataObject;

class Aggregation extends Regroupement {
    private string $loginAuteur;

    /**
     * @param String $numero
     * @param string|null $nom
     * @param string $loginAuteur
     */
    public function __construct(string $numero, ?string $nom, string $loginAuteur)
    {
        parent::__construct($numero,$nom);
        $this->loginAuteur = $loginAuteur;
    }

    public function getLoginAuteur(): string
    {
        return $this->loginAuteur;
    }

    public function setLoginAuteur(string $loginAuteur): void
    {
        $this->loginAuteur = $loginAuteur;
    }


}