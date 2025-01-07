<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

class ListeEtudianteTrieeParAgregation extends ListeEtudiante
{
    private String $numeroAgregation;
    private bool $estCroissant;
    private ListeEtudiante $decorateur;

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $numeroAgregation, bool $estCroissant, ListeEtudiante $decorateur)
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
        $this->numeroAgregation = $numeroAgregation;
        $this->estCroissant = $estCroissant;
        $this->decorateur = $decorateur;
    }

    function getWhereListe(): string
    {
        $where = "AND Ae.numeroAgregation = :numeroAgregation ";
        return $this->decorateur->getWhereListe() . $where;
    }


    protected function getValueSQL(): array
    {
        $value = ['numeroAgregation' => $this->numeroAgregation];

        return array_merge($value,$this->decorateur->getValueSQL());
    }

    protected function getSelect(): String{
        return  "SELECT e.*,u.* FROM Etudiants e 
                JOIN Utilisateurs u ON u.loginUtilisateur = e.loginEtudiant 
                JOIN AgregationEtudiant Ae ON Ae.loginEtudiant = e.loginEtudiant ";
    }

    protected function getOrderBy(): String
    {
        $isDecroissant = "";
        if(!$this->estCroissant){
            $isDecroissant = "DESC";
        }
        return " ORDER BY resultat " .$isDecroissant;
    }
}