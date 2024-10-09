<?php

namespace App\Jicursum\Modele\Repository;

class UtilisateurRepository{

    public static function recupererUtilisateurParLoginEtMdp(String $login, String $mdp): String
    {
        $sql = "SELECT recupererUtilisateur(:login, :mdp) AS nomTable";
        $pdostatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('login' => $login, 'mdp' => $mdp);
        $pdostatement->execute($values);

        $resultat = $pdostatement->fetch();
        return $resultat["nomTable"];

    }
}