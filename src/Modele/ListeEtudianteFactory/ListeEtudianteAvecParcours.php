<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;


class ListeEtudianteAvecParcours extends ListeEtudiante
{
    public function __construct(int $numeroPage, int $nbEtudiantPage)
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
    }

    function getWhereListe(): string
    {
        return " WHERE parcoursEtudiant IS NOT NULL AND parcoursEtudiant != ''";
    }

    protected function getValueSQL(): array
    {
        return [];
    }
}