<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\RegroupementAgregation;
use App\Jicursum\Modele\HTTP\Session;
use PDOException;

class AgregationRepository{

    public static function construireDepuisTableauSQL(array $agregationFormatTableau): Agregation
    {
        return new Agregation(
            $agregationFormatTableau["numeroAggregation"],
            $agregationFormatTableau["nomAggregation"],
            $agregationFormatTableau["loginAuteur"],
        );
    }

    public static function creerAgregation(String $numeroRessource, ?String $nom, String $loginAuteur):void{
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
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
            }elseif ($e->getCode() == 45002) {
                MessageFlash::ajouter("info", "Ce numéro d'agrégation est déja attribué, utilisez-en un autre");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
            }
            else{
                MessageFlash::ajouter("warning", "Problème lors de la création de l'agrégation");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
            }
        }
        MessageFlash::ajouter("success", "Agrégation crée");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
    }

    public static function supprimerAgregation(String $numeroAgregation):void{
        $sql = "CALL supprimerAggregation(:numeroAgregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        $pdoStatement->execute($values);

        MessageFlash::ajouter("success", "Agrégation supprimé");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
    }

    public static function ajouterRegroupementAgregation(String $numeroAgregation, String $numeroRegroupement, int $coefficient): void{
        $sql = "CALL ajouterRegroupementAggregation(:numeroAgregation, :numeroRegroupement, :coefficient)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation,
            'numeroRegroupement' => $numeroRegroupement,
            'coefficient' => $coefficient,
        );
        $numeroAgregationURL = urlencode($numeroAgregation);
        try{
            $pdoStatement->execute($values);
        }
        catch(PDOException $e){
            if ($e->getCode() == 45001){
                MessageFlash::ajouter("warning", "Agrégation inexistante");
                ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL","administrateur");
            }
            elseif ($e->getCode() == 45002){
                MessageFlash::ajouter("warning", "Regroupement inexistant");
                ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL","administrateur");
            }
            else{
                MessageFlash::ajouter("warning", "Problème lors de l'ajout du regroupement a l'agrégation");
                ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL","administrateur");
            }
        }
        MessageFlash::ajouter("success", "Regroupement correctement ajouter à l'agrégation");
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL","administrateur");
    }

    public static function supprimerRegroupementAgregation(String $numeroAgregation, String $numeroRegroupement):void{
        $sql = "CALL supprimerRegroupementAggregation(:numeroAgregation, :numeroRegroupement)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation,
            'numeroRegroupement' => $numeroRegroupement,
        );
        $numeroAgregationURL = urlencode($numeroAgregation);
        try{
            $pdoStatement->execute($values);}
        catch(PDOException $e){
            if ($e->getCode() == 45000){
                MessageFlash::ajouter("info", "Pas de ligne à supprimer");
            }
            else {
                MessageFlash::ajouter("warning","Problème lors de la suppression du regroupement dans l'agrégation");
            }
            ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
        }
        MessageFlash::ajouter("success", "Regroupement correctement supprimer de l'agrégation");
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL","administrateur");
    }

    public static function getAgregationsAccessible(String $loginUtilisateur): array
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

    public static function recupererAgregation(String $numeroAgregation):Agregation{
        $sql = "SELECT numeroAggregation, nomAggregation, loginAuteur FROM Aggregations WHERE numeroAggregation = :numeroAgregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        try {
            if (!$pdoStatement->execute($values)) {
                MessageFlash::ajouter("warning", "Il n'y a pas d'agrégations avec ce numéro");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
            }
        }
        catch(PDOException $e) {
            MessageFlash::ajouter("warning", "Problème lors de la recupération de l'agrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }
        $tableau = $pdoStatement->fetch();
        if (!$tableau){
            MessageFlash::ajouter("warning", "Problème lors de la recupération de l'agrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        return self::construireDepuisTableauSQL($tableau);
    }

    public static function recupererAgregations(): array {
        $sql = "SELECT numeroAggregation, nomAggregation, loginAuteur FROM Aggregations";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $agregations = [];
        foreach($pdoStatement as $row)
            $agregations[] = self::construireDepuisTableauSQL($row);

        return $agregations;
    }

    public static function recupererNoteAgregation(String $numeroAgregation, String $loginEtudiant):float{
        $sql = "SELECT resultat FROM AgregationEtudiant WHERE numeroAgregation = :numeroAgregation AND loginEtudiant = :loginEtudiant";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $pdoStatement = $pdo->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation,
            "loginEtudiant" => $loginEtudiant
        );
        $pdoStatement->execute($values);

        return $pdoStatement->fetchColumn();
    }

    public static function recuperRegroupementsAgregation(String $numeroAgregation): array{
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
            $regroupements[] = new RegroupementAgregation($tableauSQL["numRegroupement"], $tableauSQL["nomRegroupement"],$tableauSQL["coefficient"]);
        }
        return $regroupements;
    }

    public static function recupererRegroupementPossibleAjouter(String $numeroAgregation): array{
        $sql = "CALL recupererRegroupementsAggregation(:numeroAgregation)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'numeroAgregation' => $numeroAgregation
        );
        $pdoStatement->execute($values);
        //récupère les numero des regroupements possibles à ajouter, mais aussi les noms des ressources correspondantes
        $sql = "SELECT R.numeroRegroupement, S.nomRessource
                FROM RegroupementsNotes R
                JOIN Ressources S ON R.numeroRegroupement = S.numeroRessource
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

    public static function estAgregation(String $agregation): bool {
        $sql = "SELECT * FROM Aggregations WHERE numeroAggregation = :numeroAgregationTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('numeroAgregationTag' => $agregation);
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount() > 0;
    }
}