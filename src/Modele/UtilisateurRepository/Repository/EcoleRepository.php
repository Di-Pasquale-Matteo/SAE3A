<?php

namespace App\Jicursum\Modele\UtilisateurRepository\Repository;


use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\UtilisateurRepository\UtilisateurRepository;

class EcoleRepository extends UtilisateurRepository{

    // Recuperer les demandes de création de compte
    public static function construireDepuisTableauSQL(array $ecoleFormatTableau): Ecole
    {
        return new Ecole($ecoleFormatTableau["loginCompteAttente"], $ecoleFormatTableau["mdpCompteAttente"]);
    }

    public static function recupererDemandesEcoles(String $type = '')
    {
        $sql ="SELECT * from CompteEnAttente WHERE type = 'Ecole'";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauEcole = array();
        foreach ($pdoStatement as $ecoleFormatTableau) {
            $tableauEcole[] = EcoleRepository::construireDepuisTableauSQL($ecoleFormatTableau);
        }
        return $tableauEcole;
    }

}