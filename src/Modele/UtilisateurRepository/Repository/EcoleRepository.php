<?php

namespace App\Jicursum\Modele\UtilisateurRepository\Repository;


use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\UtilisateurRepository\UtilisateurRepository;

class EcoleRepository{

    public static function creerDemande(Ecole $ecole): void
    {
        if (UtilisateurRepository::loginEstDisponible($ecole)) {
            $sql = "INSERT INTO Utilisateurs(login, mdp) VALUES (:login, :mdp);
                    INSERT INTO CompteEnAttente(loginCompteAttente, mdpCompteAttente, type) VALUES (:login, :mdp, :type)";
            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

            $values = array(
                "login" => $ecole->getLogin(),
                "mdp" => $ecole->getMdp(),
                "type" => 'Ecole'
            );

            $pdoStatement->execute($values);
        }
    }

    public static function supprimerDemande(\App\Jicursum\Modele\DataObject\Ecole $ecole): void
    {
        $sql ="DELETE FROM CompteEnAttente WHERE loginCompteAttente= :login";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array("login"=>$ecole->getLogin());

        $pdoStatement->execute($values);
    }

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