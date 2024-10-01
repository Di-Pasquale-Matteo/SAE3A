<?php

namespace App\Jicursum\Modele\UtilisateurRepository\Repository;

use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Professeur;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;

class ProfesseurRepository{

    public static function construireDepuisTableauSQL(array $ecoleFormatTableau): Professeur
    {
        return new Professeur($ecoleFormatTableau["loginCompteAttente"], $ecoleFormatTableau["mdpCompteAttente"]);
    }

    public static function recupererDemandesProfesseurs()
    {
        $sql ="SELECT * from CompteEnAttente WHERE type = 'Professeur'";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauProfesseurs = array();
        foreach ($pdoStatement as $professeurFormatTableau) {
            $tableauProfesseurs[] = ProfesseurRepository::construireDepuisTableauSQL($professeurFormatTableau);
        }
        return $tableauProfesseurs;
    }
}
