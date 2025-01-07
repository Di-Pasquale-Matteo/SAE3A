<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

class ListeEtudianteRecherche extends ListeEtudiante
{

    private String $recherche;

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $recherche)
    {
        parent::__construct($numeroPage,  $nbEtudiantPage);
        $this->recherche = $recherche;
    }

    public function getWhereListe(): string
    {
        return "WHERE (e.loginEtudiant LIKE :rechercheTag
                OR emailUtilisateur LIKE :rechercheTag
                OR numEtudiant LIKE :rechercheTag
                OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
                OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag)";
    }

    protected function getValueSQL(): array{
        return array("rechercheTag" => "%".$this->recherche."%");
    }


}