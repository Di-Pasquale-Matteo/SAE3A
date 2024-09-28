<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Ecole;

class EcoleRepository{

    // Accepter une demande

    private static function ajouterCompte(Ecole $ecole): void
    {
        $sql = "INSERT INTO Ecoles (loginEcole, mdpEcole) VALUES(:login, :mdp)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            'login'=>$ecole->getLogin(),
            'mdp'=>$ecole->getMdp()
        );
        $pdoStatement->execute($values);
    }

    public static function AccepterDemande(Ecole $ecole): void
    {
        self::ajouterCompte($ecole);
        //self::supprimerDemande($ecole->getLogin());
    }
}