<?php

namespace App\Jicursum\Modele\Repository;


use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;

class EcoleRepository
{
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
}