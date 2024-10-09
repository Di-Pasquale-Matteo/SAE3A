<?php

namespace App\Jicursum\Modele\UtilisateurRepository\Repository;

use App\Jicursum\Modele\UtilisateurDataObject\DataObject\CompteAttente;
use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;

class CompteAttenteRepository{

    public static function recupererCompteAttenteParLogin(String $login) : ?CompteAttente{
        $sql= "SELECT * FROM CompteEnAttente WHERE loginCompteAttente = :loginTag";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $login,
        );
        $pdoStatement->execute($values);
        $compteAttennteFormatTableau = $pdoStatement->fetch();

        if (!$compteAttennteFormatTableau) {
            return null;
        }
        else{
            return CompteAttenteRepository::construireDepuisTableauSQL($compteAttennteFormatTableau);
        }
    }

    public static function construireDepuisTableauSQL(array $compteAttenteFormatTableau): CompteAttente
    {
        return new CompteAttente($compteAttenteFormatTableau["loginCompteAttente"], $compteAttenteFormatTableau["mdpCompteAttente"],$compteAttenteFormatTableau["type"]);
    }

}
