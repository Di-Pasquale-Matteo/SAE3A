<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Aggregation;
use App\Jicursum\Modele\HTTP\Session;
use PDOException;

class AggregationRepository{

    public static function construireDepuisTableauSQL(array $aggregationFormatTableau): Aggregation
    {
        return new Aggregation(
            $aggregationFormatTableau["numeroAggregation"],
            $aggregationFormatTableau["nomAggregation"],
            $aggregationFormatTableau["loginAuteur"],
        );
    }

    public static function creerAggregation(String $numeroRessource, ?String $nom, String $loginAuteur):void{
        $sql = "CALL creerAggregation(:numeroRessource, :nom, :loginAuteur)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            ':numeroRessource' => $numeroRessource,
            'nom' => $nom?? 'NULL',
            'loginAuteur' => $loginAuteur,
        );
        try{
            $pdoStatement->execute($values);}
        catch(PDOException $e){
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("warning", "L'auteur de l'agrégation n'est pas un utilisateur valide");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }elseif ($e->getCode() == 45002) {
                MessageFlash::ajouter("info", "Ce numéro d'agrégation est déja attribué, utilisez-en un autre");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }
            else{
                MessageFlash::ajouter("warning", "Problème lors de la création de l'agrégation");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }
        }
        MessageFlash::ajouter("success", "Aggrégation crée");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
    }

    public static function supprimerAggregation(String $numeroAggregation):void{
        $sql = "CALL supprimerAggregation(:numeroAggregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAggregation' => $numeroAggregation
        );
        $pdoStatement->execute($values);

        MessageFlash::ajouter("success", "Aggrégation supprimé");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
    }

    public static function ajouterRegroupementAggregation(String $numeroAggregation, String $numeroRegroupement, int $coefficient): void{
        $sql = "CALL ajouterRegroupementAggregation(:numeroAggregation, :numeroRegroupement, :coefficient)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAggregation' => $numeroAggregation,
            'numeroRegroupement' => $numeroRegroupement,
            'coefficient' => $coefficient,
        );
        try{
            $pdoStatement->execute($values);
        }
        catch(PDOException $e){
            if ($e->getCode() == 45001){
                MessageFlash::ajouter("warning", "Aggrégation inexistante");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }
            elseif ($e->getCode() == 45002){
                MessageFlash::ajouter("warning", "Regroupement inexistant");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }
            else{
                MessageFlash::ajouter("warning", "Problème lors de l'ajout du regroupement a l'aggrégation");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }
        }
        MessageFlash::ajouter("success", "Regroupement correctement ajouter à l'aggrégation");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
    }

    public static function supprimerRegroupementAggregation(String $numeroAggregation, String $numeroRegroupement):void{
        $sql = "CALL supprimerRegroupementAggregation(:numeroAggregation, :numeroRegroupement)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAggregation' => $numeroAggregation,
            'numeroRegroupement' => $numeroRegroupement,
        );
        try{
            $pdoStatement->execute($values);}
        catch(PDOException $e){
            MessageFlash::ajouter("warning", "Problème lors de la suppression du regroupement dans l'aggrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        MessageFlash::ajouter("success", "Regroupement correctement supprimer de l'aggrégation");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
    }

    public static function getAggregationsAccessible(String $loginUtilisateur): array
    {
        $sql = "CALL getAggregationsAccessible(:login);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'login' => $loginUtilisateur
        );
        $pdoStatement->execute($values);

        $sql = "SELECT * FROM AggregationsAccessibles";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        $aggregations = array();
        foreach ($pdoStatement as $tableauSQL) {
            $aggregations[] = self::recupererAggregation($tableauSQL["numeroAggregation"]);
        }
        return $aggregations;
    }

    public static function recupererAggregation(String $numeroAggregation):Aggregation{
        $sql = "SELECT * FROM Aggregations WHERE numeroAggregation = :numeroAggregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAggregation' => $numeroAggregation
        );
        try {
            if (!$pdoStatement->execute($values)) {
                MessageFlash::ajouter("warning", "Il n'y a pas d'aggrégations avec ce numéro");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation","administrateur");
            }
        }
        catch(PDOException $e) {
            MessageFlash::ajouter("warning", "Problème lors de la recupération de l'aggrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAggregation", "administrateur");
        }
        return self::construireDepuisTableauSQL($pdoStatement->fetch());
    }

    public static function recupererNoteAggregation(String $numeroAggregation, String $loginEtudiant):float{
        // A IMPLEMENTER
        return 0;
    }
}