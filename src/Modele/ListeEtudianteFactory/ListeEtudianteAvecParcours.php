<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;


class ListeEtudianteAvecParcours extends ListeEtudiante
{
    private ListeEtudiante $decorateur;

    public function __construct(ListeEtudiante $decorateur)
    {
        parent::__construct($decorateur->numeroPage, $decorateur->nbEtudiantPage);
        $this->decorateur = $decorateur;
    }

    function getWhereListe(): string
    {
        return $this->decorateur->getWhereListe()." AND parcoursEtudiant IS NOT NULL AND parcoursEtudiant != ''";
    }

    protected function getValueSQL(): array
    {
        return $this->decorateur->getValueSQL();
    }
}