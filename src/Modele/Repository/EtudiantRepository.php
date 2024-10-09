<?php

namespace App\JiCursum\Modele\Repository;

use App\JiCursum\Modele\DataObject\ConnexionBaseDeDonnees;
use App\JiCursum\Modele\DataObject\Etudiant;
use App\JiCursum\Modele\DataObject\Moyenne;

class EtudiantRepository
{
    public static function recupererEtudiantParLogin(string $login) : ?Etudiant {
        $sql = "SELECT * from Etudiants WHERE loginEtudiant = :loginTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "loginTag" => $login
        );
        $pdoStatement->execute($values);

        $etudiantFormatTableau = $pdoStatement->fetch();

        if (!$etudiantFormatTableau) return null;
        return EtudiantRepository::construireDepuisTableauSQL($etudiantFormatTableau);
    }

    public static function construireDepuisTableauSQL(array $etudiantFormatTableau) : Etudiant {
        return new Etudiant(
            $etudiantFormatTableau["loginEtudiant"],
            $etudiantFormatTableau["mdpEtudiant"],
            $etudiantFormatTableau["numEtudiant"],
            $etudiantFormatTableau["nomEtudiant"],
            $etudiantFormatTableau["prenomEtudiant"],
            $etudiantFormatTableau["mailEtudiant"]
        );
    }

    public static function recupererMoyennes(Etudiant $etudiant) : array
    {
        $sql = "SELECT * FROM Moyennes WHERE loginEtudiantMoyenne = :loginTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $etudiant->getLogin()
        );
        $pdoStatement->execute($values);

        $tabMoyennes = [];
        foreach ($pdoStatement as $moyennesql) {
            $moyenne = new Moyenne(
                $moyennesql["loginEtudiantMoyenne"],
                $moyennesql["numeroSemestreMoyenne"],
                $moyennesql["numeroUEMoyenne"],
                $moyennesql["noteMoyenne"]
            );
            $tabMoyennes[] = $moyenne;
        }
        usort($tabMoyennes, 'comparerMoyennes');
        return $tabMoyennes;
    }

    function comparerMoyennes(Moyenne $a, Moyenne  $b) : int {
        // Comparer d'abord par numeroUE
        if ($a->getNumeroUE() == $b->getNumeroUE()) {
            // Si les numeroUE sont identiques, comparer par numeroSemestre
            return $a->getNumeroSemestre() - $b->getNumeroSemestre();
        }
        // Comparer par numeroUE
        return $a->getNumeroUE() - $b->getNumeroUE();
    }
}