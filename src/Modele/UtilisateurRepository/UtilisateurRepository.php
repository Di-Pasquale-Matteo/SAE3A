<?php

namespace App\Jicursum\Modele\UtilisateurRepository;

use App\Jicursum\Modele\UtilisateurDataObject\Utilisateur;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;

abstract class UtilisateurRepository
{

    // Recuperer les demandes de création de compte
    protected static function recupererDemandesType(String $type = ''): void
    {
        $sql ="SELECT * from CompteEnAttente :conditionType";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if($type == ''){
            $values = array(":conditionType"=>'');
        }
        else{
            $values = array(":conditionType"=>"WHERE type=$type");
        }

        $pdoStatement->execute($values);
    }
    public static function recupererDemandes(): void
    {
        self::recupererDemandesType();
    }

}