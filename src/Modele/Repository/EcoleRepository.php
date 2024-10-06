<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;

class EcoleRepository{

    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        $sql = "INSERT INTO DemandesAutorisation (loginEtudiantDemande, loginEcoleDemande) VALUES (:loginEtudiant, :loginEcole)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        try {
            $pdoStatement->execute($values);
        }
        catch (\PDOException $erreur) {
            return false;
        }

        return true;
    }



}