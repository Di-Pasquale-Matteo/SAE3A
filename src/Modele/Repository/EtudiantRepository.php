<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;

class EtudiantRepository{

    public static function refuserDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        return self::supprimerDemandeAccesprofil($etudiant, $ecole);
    }

    public static function accepterDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        if (self::supprimerDemandeAccesprofil($etudiant, $ecole)) {
            $sql = "INSERT INTO Autorisations (loginEtudiantAutorisation, loginEcoleAutorisation) VALUES (:loginEtudiant, :loginEcole)";
            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
            $values = array(
                "loginEtudiant" => $etudiant->getLogin(),
                "loginEcole" => $ecole->getLogin()
            );
            $pdoStatement->execute($values);
            return true;
        }
        else{
            return false;
        }
    }

    private static function supprimerDemandeAccesprofil(Etudiant $etudiant, Ecole $ecole): bool
    {
        $sql = "DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtudiant AND loginEcoleDemande = :loginEcole";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        $nbColonnes = $pdoStatement->rowCount();
        try {
            $pdoStatement->execute($values);
            if ($nbColonnes == $pdoStatement->rowCount()) {
                return false;
            }
        }
        catch (\PDOException $erreur) {
            return false;
        }
        return true;
    }


}