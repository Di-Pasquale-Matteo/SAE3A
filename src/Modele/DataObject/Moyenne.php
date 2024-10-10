<?php

namespace App\JiCursum\Modele\DataObject;

class Moyenne
{
    private string $loginEtudiant;
    private string $numeroRessource;
    private string $nomRessource;
    private float $note;

    public function __construct(
        string $loginEtudiant,
        string $numeroRessource,
        string $nomRessource,
        float $note
    )
    {
        $this->loginEtudiant = $loginEtudiant;
        $this->numeroRessource = $numeroRessource;
        $this->nomRessource = $nomRessource;
        $this->note = $note;
    }

    public function getLoginEtudiant(): string{
        return $this->loginEtudiant;
    }

    public function getNumeroRessource(): string{
        return $this->numeroRessource;
    }

    public function getNomRessource(): string
    {
        return $this->nomRessource;
    }

    public function getNote(): float{
        return $this->note;
    }

}