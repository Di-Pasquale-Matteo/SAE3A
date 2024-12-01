<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\RegroupementAgregation;
use PDOException;

class AgregationRepository
{

    public static function construireDepuisTableauSQL(array $agregationFormatTableau): Agregation
    {
        return new Agregation(
            $agregationFormatTableau["numeroAggregation"],
            $agregationFormatTableau["nomAggregation"],
            $agregationFormatTableau["loginAuteur"],
        );
    }

    public static function creerAgregation(string $numeroRessource, ?string $nom, string $loginAuteur): void
    {
        $sql = "CALL creerAggregation(:numeroRessource, :nom, :loginAuteur)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            ':numeroRessource' => $numeroRessource,
            'nom' => $nom ?? 'NULL',
            'loginAuteur' => $loginAuteur,
        );
        try {
            $pdoStatement->execute($values);
        } catch (PDOException $e) {
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("warning", "L'auteur de l'agrégation n'est pas un utilisateur valide");
            } elseif ($e->getCode() == 45002) {
                MessageFlash::ajouter("info", "Ce numéro d'agrégation est déja attribué, utilisez-en un autre");
            } else {
                MessageFlash::ajouter("warning", "Problème lors de la création de l'agrégation");
            }
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }
        MessageFlash::ajouter("success", "Agrégation crée");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    public static function supprimerAgregation(string $numeroAgregation): void
    {
        $sql = "CALL supprimerAggregation(:numeroAgregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        $pdoStatement->execute($values);

        MessageFlash::ajouter("success", "Agrégation supprimé");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    public static function ajouterRegroupementAgregation(string $numeroAgregation, string $numeroRegroupement, int $coefficient): void
    {
        $sql = "CALL ajouterRegroupementAggregation(:numeroAgregation, :numeroRegroupement, :coefficient)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation,
            'numeroRegroupement' => $numeroRegroupement,
            'coefficient' => $coefficient,
        );
        $numeroAgregationURL = urlencode($numeroAgregation);
        try {
            $pdoStatement->execute($values);
        } catch (PDOException $e) {
            if ($e->getCode() == 45001) {
                MessageFlash::ajouter("warning", "Agrégation inexistante");
            } elseif ($e->getCode() == 45002) {
                MessageFlash::ajouter("warning", "Regroupement inexistant");
            } else {
                MessageFlash::ajouter("warning", "Problème lors de l'ajout du regroupement a l'agrégation");
            }
            ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
        }
        MessageFlash::ajouter("success", "Regroupement correctement ajouter à l'agrégation");
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    public static function supprimerRegroupementAgregation(string $numeroAgregation, string $numeroRegroupement): void
    {
        $sql = "CALL supprimerRegroupementAggregation(:numeroAgregation, :numeroRegroupement)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation,
            'numeroRegroupement' => $numeroRegroupement,
        );
        $numeroAgregationURL = urlencode($numeroAgregation);
        try {
            $pdoStatement->execute($values);
        } catch (PDOException $e) {
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("info", "Pas de ligne à supprimer");
            } else {
                MessageFlash::ajouter("warning", "Problème lors de la suppression du regroupement dans l'agrégation");
            }
            ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
        }
        MessageFlash::ajouter("success", "Regroupement correctement supprimer de l'agrégation");
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    public static function getAgregationsAccessible(string $loginUtilisateur): array
    {
        $sql = "CALL getAggregationsAccessible(:login);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'login' => $loginUtilisateur
        );
        $pdoStatement->execute($values);

        $sql = "SELECT * FROM AggregationsAccessibles";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        $agregations = array();
        foreach ($pdoStatement as $tableauSQL) {
            $agregations[] = self::recupererAgregation($tableauSQL["numeroAggregation"]);
        }
        return $agregations;
    }

    public static function recupererAgregation(string $numeroAgregation): Agregation
    {
        $sql = "SELECT numeroAggregation, nomAggregation, loginAuteur FROM SAE3A_Q1D.Aggregations WHERE numeroAggregation = :numeroAgregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        try {
            if (!$pdoStatement->execute($values)) {
                MessageFlash::ajouter("warning", "Il n'y a pas d'agrégations avec ce numéro");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
            }
        } catch (PDOException) {
            MessageFlash::ajouter("warning", "Problème lors de la recupération de l'agrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }
        $tableau = $pdoStatement->fetch();
        if (!$tableau) {
            MessageFlash::ajouter("warning", "Problème lors de la recupération de l'agrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }
        return self::construireDepuisTableauSQL($tableau);
    }

    public static function recupererAgregations(): array
    {
        $sql = "SELECT numeroAggregation, nomAggregation, loginAuteur FROM SAE3A_Q1D.Aggregations";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $agregations = [];
        foreach ($pdoStatement as $row)
            $agregations[] = self::construireDepuisTableauSQL($row);

        return $agregations;
    }

    public static function recupererNoteAgregation(string $numeroAgregation, string $loginEtudiant): float
    {
        $sql = "SELECT resultat FROM SAE3A_Q1D.AgregationEtudiant WHERE numeroAgregation = :numeroAgregation AND loginEtudiant = :loginEtudiant";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $pdoStatement = $pdo->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation,
            "loginEtudiant" => $loginEtudiant
        );
        $pdoStatement->execute($values);

        return $pdoStatement->fetchColumn();
    }

    public static function recuperRegroupementsAgregation(string $numeroAgregation): array
    {
        $sql = "CALL recupererRegroupementsAggregation(:numeroAgregation);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        $pdoStatement->execute($values);

        $sql = "SELECT * FROM RegroupementDansAggregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $regroupements = array();
        foreach ($pdoStatement as $tableauSQL) {
            $regroupements[] = new RegroupementAgregation($tableauSQL["numRegroupement"], $tableauSQL["nomRegroupement"], $tableauSQL["coefficient"]);
        }
        return $regroupements;
    }

    public static function recupererRegroupementPossibleAjouter(string $numeroAgregation): array
    {
        $sql = "CALL recupererRegroupementsAggregation(:numeroAgregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        $pdoStatement->execute($values);
        //Récupère les numéros des regroupements possibles à ajouter, mais aussi les noms des ressources correspondantes
        $sql = "SELECT R.numeroRegroupement, S.nomRessource
                FROM SAE3A_Q1D.RegroupementsNotes R
                JOIN SAE3A_Q1D.Ressources S ON R.numeroRegroupement = S.numeroRessource
                WHERE R.numeroRegroupement NOT IN (SELECT numRegroupement FROM RegroupementDansAggregation)
                AND R.numeroRegroupement != :numeroAgregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($values);

        $regroupements = array();
        foreach ($pdoStatement as $tableauSQL) {
            $regroupements[] = $tableauSQL;
        }
        //soit $regroupements un tableau contenant des couples 'numeroRegroupement' et 'nomRessource'
        return $regroupements;
    }

    public static function estAgregation(string $agregation): bool
    {
        $sql = "SELECT * FROM SAE3A_Q1D.Aggregations WHERE numeroAggregation = :numeroAgregationTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('numeroAgregationTag' => $agregation);
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount() > 0;
    }
}