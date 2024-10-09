<?php

namespace App\JiCursum\Modele\DataObject;

class Moyenne
{
    private string $loginEtudiant;
    private int $numeroSemestre;
    private int $numeroUE;
    private float $note;

    public function __construct(
        string $loginEtudiant,
        int $numeroSemestre,
        int $numeroUE,
        float $note
    )
    {
        $this->loginEtudiant = $loginEtudiant;
        $this->numeroSemestre = $numeroSemestre;
        $this->numeroUE = $numeroUE;
        $this->note = $note;
    }

    public function getLoginEtudiant(): string{
        return $this->loginEtudiant;
    }

    public function getNumeroSemestre(): int{
        return $this->numeroSemestre;
    }

    public function getNumeroUE(): int{
        return $this->numeroUE;
    }

    public function getNote(): float{
        return $this->note;
    }

}