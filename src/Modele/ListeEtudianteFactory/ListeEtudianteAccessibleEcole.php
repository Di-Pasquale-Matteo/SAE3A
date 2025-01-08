<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;


class ListeEtudianteAccessibleEcole extends ListeEtudiante
{
    private String $loginEcole;
    private ListeEtudiante $decorateur;

    public function __construct(String $loginEcole, ListeEtudiante $decorateur)
    {
        parent::__construct($decorateur->numeroPage, $decorateur->nbEtudiantPage);
        $this->loginEcole = $loginEcole;
        $this->decorateur = $decorateur;
    }

    function getWhereListe(): string
    {
        return $this->decorateur->getWhereListe()." AND EXISTS (SELECT * FROM Autorisations WHERE loginEtudiantAutorisation = e.loginEtudiant AND loginEcoleAutorisation = :loginEcole)";
    }

    protected function getValueSQL(): array
    {
        $value = ["loginEcole" => $this->loginEcole];

        return array_merge($value,$this->decorateur->getValueSQL());
    }
}