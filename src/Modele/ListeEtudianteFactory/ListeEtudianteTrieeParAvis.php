<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;


class ListeEtudianteTrieeParAvis extends ListeEtudiante
{
    private String $nomPoursuite;
    private bool $estCroissant;
    private ListeEtudiante $decorateur;

    public function __construct(String $nomPoursuite, bool $estCroissant, ListeEtudiante $decorateur)
    {
        parent::__construct($decorateur->numeroPage, $decorateur->nbEtudiantPage);
        $this->nomPoursuite = $nomPoursuite;
        $this->estCroissant = $estCroissant;
        $this->decorateur = $decorateur;
    }

    function getWhereListe(): string
    {
        return $this->decorateur->getWhereListe();
    }

    protected function getValueSQL(): array
    {
        $value = ['poursuite' => $this->nomPoursuite];

        return array_merge($value,$this->decorateur->getValueSQL());
    }

    protected function getSelect(): String{
        return  "SELECT e.*, u.*, Ae.* FROM Etudiants e 
                LEFT JOIN Utilisateurs u ON u.loginUtilisateur = e.loginEtudiant 
                LEFT JOIN AvisEtudiant Ae 
                    ON Ae.loginEtudiantAvisEtudiant = e.loginEtudiant 
                    AND Ae.nomPoursuiteAvisEtudiant = 'Master en management'";
    }

    protected function getOrderBy(): String
    {
        $isDecroissant = "";
        if(!$this->estCroissant){
            $isDecroissant = "DESC";
        }
        return " ORDER BY labelAvisEtudiant "    .$isDecroissant;
    }
}