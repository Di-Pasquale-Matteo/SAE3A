<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

class ListeEtudianteTriee extends ListeEtudiante
{
    private ListeEtudiante $decorateur;
    private String $categorie;
    private bool $croissant;
    private static $mapCategorie = ["Prénom" => 'prenomEtudiant',
        "Nom" => 'nomEtudiant',
        "Numéro d'Étudiant" => 'numEtudiant',
        "Mail" => 'emailUtilisateur',
        "Parcours" => 'parcoursEtudiant',
        ];

    public function __construct(String $categorie, bool $croissant, ListeEtudiante $decorateur)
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
        return $this->decorateur->getWhereListe() . " ORDER BY ". self::$mapCategorie[$this->categorie] . " " . $order ;
    }

    protected function getValueSQL(): array
    {
        return $this->decorateur->getValueSQL();
    }
}