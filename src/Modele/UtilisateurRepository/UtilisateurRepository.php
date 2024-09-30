<?php

namespace App\Jicursum\Modele\UtilisateurRepository;

use App\Jicursum\Modele\UtilisateurDataObject\Utilisateur;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;

abstract class UtilisateurRepository
{
    public static function loginEstDisponible(Utilisateur $utilisateur): bool{
        $sql = "SELECT * FROM Utilisateurs WHERE login = :login";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $utilisateur->getLogin(),
        );
        $pdoStatement->execute($values);


        return !$pdoStatement->fetch();
    }

}