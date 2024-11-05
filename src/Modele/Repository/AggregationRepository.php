<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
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
                ControleurUtilisateur::afficherErreur("L'auteur de l'aggrégation n'est pas un utilisateur valide");
            }
            else{
                ControleurUtilisateur::afficherErreur("Problème lors de la création de l'aggrégation");
            }
        }
    }

    public static function supprimerAggregation(String $numeroAggregation):void{
        $sql = "CALL supprimerAggregation(:numeroAggregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAggregation' => $numeroAggregation
        );
        $pdoStatement->execute($values);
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
                ControleurUtilisateur::afficherErreur("Aggrégation inexistante");
            }
            elseif ($e->getCode() == 45002){
                ControleurUtilisateur::afficherErreur("Regroupement inexistant");
            }
            else{
                ControleurUtilisateur::afficherErreur("Problème lors de l'ajout du regroupement a l'aggrégation");
            }
        }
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
            ControleurUtilisateur::afficherErreur("Problème lors de la suppression de l'aggrégation");
        }
    }

    public static function getAggregationsAccessible(String $loginUtilisateur): array
    {
        $sql = "CALL getAggregationsAccessible(:login)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'login' => $loginUtilisateur
        );
        $pdoStatement->execute($values);

        $aggregations = array();
        foreach ($pdoStatement as $aggregationSQL) {
            $aggregations[] = AggregationRepository::construireDepuisTableauSQL($aggregationSQL);
        }

        return $aggregations;
    }

    public static function recupererAggregation(String $numeroAggregation):Aggregation{
        $sql = "CALL recupererAggregation(:numeroAggregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAggregation' => $numeroAggregation
        );
        try {
            $pdoStatement->execute($values);
        }
        catch(PDOException $e){
            if ($e->getCode() == 45000) {
                ControleurUtilisateur::afficherErreur("Il n'y a pas d'aggrégations avec ce numéro");
            }
            else{
                ControleurUtilisateur::afficherErreur("Problème lors de la recupération de l'aggrégation");
            }
        }
        return self::construireDepuisTableauSQL($pdoStatement->fetch());
    }
}