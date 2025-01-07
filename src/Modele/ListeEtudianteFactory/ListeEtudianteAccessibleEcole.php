<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;


class ListeEtudianteAccessibleEcole extends ListeEtudiante
{
    private String $loginEcole;

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $loginEcole)
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
        $this->loginEcole = $loginEcole;
    }

    function getWhereListe(): string
    {
        return " WHERE EXISTS (SELECT * FROM Autorisations WHERE loginEtudiantAutorisation = e.loginEtudiant AND loginEcoleAutorisation = :loginEcole)";
    }

    protected function getValueSQL(): array
    {
        return ["loginEcole" => $this->loginEcole];
    }
}