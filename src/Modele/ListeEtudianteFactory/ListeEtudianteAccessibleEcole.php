<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

use App\Jicursum\Modele\ListeEtudianteFactory\I_ListeEtudiante;

class ListeEtudianteAccessibleEcole extends I_ListeEtudiante
{
    private String $loginEcole;

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $loginEcole)
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
        $this->loginEcole = $loginEcole;
    }

    function getWhereListe(): string
    {
        return " WHERE EXISTS (SELECT * FROM Autorisations WHERE loginEtudiantAutorisation = loginEtudiant AND loginEcoleAutorisation = :loginEcole)";
    }

    protected function getValueSQL(): array
    {
        return ["loginEcole" => $this->loginEcole];
    }
}