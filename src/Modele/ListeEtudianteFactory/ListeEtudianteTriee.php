<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

use App\Jicursum\Modele\ListeEtudianteFactory\I_ListeEtudiante;

class ListeEtudianteTriee extends I_ListeEtudiante
{
    private I_ListeEtudiante $decorateur;
    private String $categorie;
    private bool $croissant;
    private static $mapCategorie = ["Prénom" => 'prenomEtudiant',
        "Nom" => 'nomEtudiant',
        "Numéro d'Étudiant" => 'numEtudiant',
        "Mail" => 'emailUtilisateur',
        "Parcours" => 'parcoursEtudiant',
        ];

    public function __construct(String $categorie, bool $croissant, I_ListeEtudiante $decorateur)
    {
        parent::__construct($decorateur->numeroPage, $decorateur->nbEtudiantPage);
        $this->categorie = $categorie;
        $this->croissant = $croissant;
        $this->decorateur = $decorateur;
    }

    function getWhereListe(): string
    {
        $order = "";
        if (!$this->croissant){
            $order = "DESC";
        }
        return $this->decorateur->getWhereListe() . " ORDER BY :categorie " . $order ;
    }

    protected function getValueSQL(): array
    {
        return $this->decorateur->getValueSQL() +["categorie" => self::$mapCategorie[$this->categorie]];
    }
}