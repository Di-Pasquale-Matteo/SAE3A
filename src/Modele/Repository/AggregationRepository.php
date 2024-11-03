<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Modele\DataObject\Aggregation;

class AggregationRepository{

    public static function construireDepuisTableauSQL(array $aggregationFormatTableau): Aggregation
    {
        return new Aggregation(
            $aggregationFormatTableau["idAggregation"],
            $aggregationFormatTableau["nomAggregation"],
            $aggregationFormatTableau["loginAuteur"],
        );
    }

    public static function creerAggregation(?String $nom, String $loginAuteur):void{
        $sql = "CALL creerAggregation(:nom, :loginAuteur)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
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

    public static function supprimerAggregation(int $idAggregation):void{
        $sql = "CALL supprimerAggregation(:idAggregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'idAggregation' => $idAggregation
        );
        $pdoStatement->execute($values);
    }

    public static function ajouterRessourceAggregation(int $idAggregation, String $numeroRessource, int $coefficient): void{
        $sql = "CALL ajouterRessourceAggregation(:idAggregation, :numeroRessource, :coefficient)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'idAggregation' => $idAggregation,
            'numeroRessource' => $numeroRessource,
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
                ControleurUtilisateur::afficherErreur("Ressource inexistante");
            }
            else{
                ControleurUtilisateur::afficherErreur("Problème lors de l'ajout de la ressource a l'aggrégation");
            }
        }
    }

    public static function supprimerRessourceAggregation(int $idAggregation, String $numeroRessource):void{
        $sql = "CALL supprimerRessourceAggregation(:idAggregation, :numeroRessource)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'idAggregation' => $idAggregation,
            'numeroRessource' => $numeroRessource,
        );
        try{
            $pdoStatement->execute($values);}
        catch(PDOException $e){
            ControleurUtilisateur::afficherErreur("Problème lors de la création de l'aggrégation");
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
}