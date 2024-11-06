<?php

namespace App\Jicursum\Modele\DataObject;

class Aggregation{
    private String $numero;
    private ?string $nom;
    private string $loginAuteur;

    /**
     * @param String $numero
     * @param string|null $nom
     * @param string $loginAuteur
     */
    public function __construct(string $numero, ?string $nom, string $loginAuteur)
    {
        $this->numero = $numero;
        $this->nom = $nom;
        $this->loginAuteur = $loginAuteur;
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

    public function getLoginAuteur(): string
    {
        return $this->loginAuteur;
    }

    public function setLoginAuteur(string $loginAuteur): void
    {
        $this->loginAuteur = $loginAuteur;
    }


}