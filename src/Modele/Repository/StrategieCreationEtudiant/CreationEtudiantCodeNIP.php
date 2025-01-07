<?php

namespace App\Jicursum\Modele\Repository\StrategieCreationEtudiant;

use App\Jicursum\Lib\MotDePasse;

class CreationEtudiantCodeNIP implements StrategieCreationEtudiant
{
    private String $codeNip;

    public function __construct(String $codeNip)
    {
        $this->codeNip = $codeNip;
    }

    function getLogin(): string
    {
        return $this->codeNip;
    }

    function getMotDePasse(): string
    {
        return MotDePasse::hacher($this->codeNip);
    }

    function getEmail(): string
    {
        return "null";
    }
}