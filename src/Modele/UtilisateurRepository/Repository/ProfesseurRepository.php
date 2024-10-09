<?php

namespace App\Jicursum\Modele\UtilisateurRepository\Repository;

use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Professeur;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;

class ProfesseurRepository{

    public static function supprimerDemande(Professeur $professeur): void
    {
        $sql ="DELETE FROM CompteEnAttente WHERE loginCompteAttente= :login";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array("login"=>$professeur->getLogin());

        $pdoStatement->execute($values);
    }

    public static function construireDepuisTableauSQL(array $professeurFormatTableau): Professeur
    {
        return new Professeur($professeurFormatTableau["loginCompteAttente"], $professeurFormatTableau["mdpCompteAttente"]);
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

    public static function ajouterProfesseur(Professeur $professeur): void{
        $sql = "INSERT INTO Professeurs(loginProfesseur,mdpProfesseur) VALUES(:login, :mdp)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $professeur->getLogin(),
            "mdp" => $professeur->getMdp()
        );

        $pdoStatement->execute($values);
    }

    public static function recupererProfesseurParLogin(String $login) : ?Professeur{
        $sql= "SELECT * FROM Professeurs WHERE loginProfesseur = :loginTag";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $login,
        );
        $pdoStatement->execute($values);
        $professeurFormatTableau = $pdoStatement->fetch();

        if (!$professeurFormatTableau) {
            return null;
        }
        else{
            return ProfesseurRepository::construireDepuisTableauSQL($professeurFormatTableau);
        }
    }
}
