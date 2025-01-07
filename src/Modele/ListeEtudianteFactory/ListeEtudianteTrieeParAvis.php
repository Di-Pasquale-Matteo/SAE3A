<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;


class ListeEtudianteTrieeParAvis extends ListeEtudiante
{
    private String $nomParcours;
    private bool $estCroissant;
    private ListeEtudiante $decorateur;

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $nomParcours, bool $estCroissant, ListeEtudiante $decorateur)
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
        $this->nomParcours = $nomParcours;
        $this->estCroissant = $estCroissant;
        $this->decorateur = $decorateur;
    }

    function getWhereListe(): string
    {
        return $this->decorateur->getWhereListe();
    }

    protected function getValueSQL(): array
    {
        $value = ['numeroAgregation' => $this->numeroAgregation];

        return array_merge($value,$this->decorateur->getValueSQL());
    }
}