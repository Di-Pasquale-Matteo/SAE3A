<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\RegroupementAgregation;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use PDOException;

class AgregationRepository extends AbstractRepository
{
    /*>>>===---Partie Caractéristiques---===<<<*/
    public function construireDepuisTableauSQL(array $objetFormatTableau): Agregation
    {
        return new Agregation(
            $objetFormatTableau["numeroAggregation"],
            $objetFormatTableau["nomAggregation"],
            $objetFormatTableau["loginAuteur"],
        );
    }

    protected function getNomTable(): string
    {
        return "Aggregations";
    }

    protected function getNomClePrimaire(): string
    {
        return "numeroAggregation";
    }

    protected function getNomsColonnes(): array
    {
        return ["numeroAggregation", "nomAggregation", "loginAuteur"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Agregation $objet */
        return [
            "numeroAggregationTag" => $objet->getNumero(),
            "nomAggregationTag" => $objet->getNom(),
            "loginAuteurTag" => $objet->getLoginAuteur(),
        ];
    }
    /////////////////////////////////////////////

    public static function creerAgregation(Agregation $agregation): void
    {
        $sql = "CALL creerAggregation(:numeroRessource, :nom, :loginAuteur)";
        $values = [
            'numeroRessource' => $agregation->getNumero(),
            'nom' => $agregation->getNom() ?? 'null',
            'loginAuteur' => $agregation->getLoginAuteur(),
        ];
        try {
            self::execute($sql, $values);
            MessageFlash::ajouter("success", "Agrégation créée");
        } catch (PDOException $e) {
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("warning", "L'auteur de l'agrégation n'est pas un utilisateur valide");
            } elseif ($e->getCode() == 45002) {
                MessageFlash::ajouter("info", "Ce numéro d'agrégation est déja attribué, utilisez-en un autre");
            } else {
                MessageFlash::ajouter("warning", "Problème lors de la création de l'agrégation");
            }
        }
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    public static function supprimerAgregation(string $numeroAgregation): void
    {
        $sql = "CALL supprimerAggregation(:numeroAgregation)";
        self::execute($sql,['numeroAgregation' => $numeroAgregation]);
        MessageFlash::ajouter("success", "Agrégation supprimée");
        ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    public static function ajouterRegroupementAgregation(string $numeroAgregation, string $numeroRegroupement, int $coefficient): void
    {
        $sql = "CALL ajouterRegroupementAggregation(:numeroAgregation, :numeroRegroupement, :coefficient)";
        $values = [
            'numeroAgregation' => $numeroAgregation,
            'numeroRegroupement' => $numeroRegroupement,
            'coefficient' => $coefficient,
        ];
        $numeroAgregationURL = urlencode($numeroAgregation);
        try {
            self::execute($sql, $values);
            MessageFlash::ajouter("success", "Regroupement correctement ajouter à l'agrégation");
        } catch (PDOException $e) {
            if ($e->getCode() == 45001) {
                MessageFlash::ajouter("warning", "Agrégation inexistante");
            } elseif ($e->getCode() == 45002) {
                MessageFlash::ajouter("warning", "Regroupement inexistant");
            } else {
                MessageFlash::ajouter("warning", "Problème lors de l'ajout du regroupement a l'agrégation");
            }
        }
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    public static function supprimerRegroupementAgregation(string $numeroAgregation, string $numeroRegroupement): void
    {
        $sql = "CALL supprimerRegroupementAggregation(:numeroAgregation, :numeroRegroupement)";
        $values = [
            'numeroAgregation' => $numeroAgregation,
            'numeroRegroupement' => $numeroRegroupement,
        ];
        $numeroAgregationURL = urlencode($numeroAgregation);
        try {
            self::execute($sql,$values);

        } catch (PDOException $e) {
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("info", "Pas de ligne à supprimer");
            } else {
                MessageFlash::ajouter("warning", "Problème lors de la suppression du regroupement dans l'agrégation");
            }
        }
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    public static function getAgregationsAccessible(): array
    {
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        self::execute("CALL getAggregationsAccessible('$loginUtilisateur');");
        $agregationsFormatSQL = self::fetchAll("SELECT * FROM AggregationsAccessibles");
        $agregations = [];
        foreach ($agregationsFormatSQL as $agregationFormatSQL) {
            $agregations[] = self::recupererAgregation($agregationFormatSQL["numeroAggregation"]);
        }
        return $agregations;
    }

    public static function recupererAgregation(string $numeroAgregation): Agregation
    {
        $sql = "SELECT numeroAggregation, nomAggregation, loginAuteur FROM Aggregations WHERE numeroAggregation = :numeroAgregation";
        $values = ['numeroAgregation' => $numeroAgregation];

        $tableau = [];
        try {
            $pdoStatement = self::execute($sql, $values);
            if (!$pdoStatement || !($tableau = $pdoStatement->fetch())) {
                MessageFlash::ajouter("warning", "Problème lors de la recupération de l'agrégation");
                ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
            }
        } catch (PDOException) {
            MessageFlash::ajouter("warning", "Problème lors de la recupération de l'agrégation");
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }
        return (new AgregationRepository)->construireDepuisTableauSQL($tableau);
    }

    public static function recupererAgregations(): array
    {
        $agregationsFormatTableau = self::fetchAll("SELECT numeroAggregation, nomAggregation, loginAuteur FROM Aggregations");

        $agregations = [];
        foreach ($agregationsFormatTableau as $agregationFormatTableau)
            $agregations[] = (new AgregationRepository)->construireDepuisTableauSQL($agregationFormatTableau);
        return $agregations;
//        return (new AgregationRepository)->recuperer();
    }

    public static function recupererNoteAgregation(string $numeroAgregation, string $loginEtudiant): float
    {
        $sql = "SELECT resultat FROM AgregationEtudiant WHERE numeroAgregation = :numeroAgregation AND loginEtudiant = :loginEtudiant";
        $values = [
            'numeroAgregation' => $numeroAgregation,
            "loginEtudiant" => $loginEtudiant
        ];
        return self::fetchSingle($sql, $values)["resultat"];
    }

    public static function recuperRegroupementsAgregation(string $numeroAgregation): array
    {
        $sql = "CALL recupererRegroupementsAggregation(:numeroAgregation);";
        $values = ['numeroAgregation' => $numeroAgregation];
        self::execute($sql, $values);
        $pdoStatement = self::execute("SELECT * FROM RegroupementDansAggregation");
        $regroupements = [];
        foreach ($pdoStatement as $tableauSQL) {
            $regroupements[] = new RegroupementAgregation(
                $tableauSQL["numRegroupement"],
                $tableauSQL["nomRegroupement"],
                $tableauSQL["coefficient"]
            );
        }
        return $regroupements;
    }

    public static function recupererRegroupementPossibleAjouter(string $numeroAgregation): array
    {
        $sql = "CALL recupererRegroupementsAggregation(:numeroAgregation)";
        $values = ['numeroAgregation' => $numeroAgregation];
        self::execute($sql, $values);
        //Récupère les numéros des regroupements possibles à ajouter, mais aussi les noms des ressources correspondantes
        $sql2 = "SELECT R.numeroRegroupement, S.nomRessource
                FROM RegroupementsNotes R
                JOIN Ressources S ON R.numeroRegroupement = S.numeroRessource
                WHERE R.numeroRegroupement NOT IN (SELECT numRegroupement FROM RegroupementDansAggregation)
                AND R.numeroRegroupement != :numeroAgregation";

        $regroupements = [];
        foreach (self::execute($sql2, $values) as $regroupementFormatSQL) {
            $regroupements[] = [
                "numeroRegroupement" => $regroupementFormatSQL["numeroRegroupement"],
                "nomRessource" => $regroupementFormatSQL["nomRessource"],
            ];
        }
        return $regroupements;
    }

    public static function estAgregation(string $agregation): bool
    {
        $nomTable = (new AgregationRepository)->getNomTable();
        $sql = "SELECT * FROM $nomTable WHERE numeroAggregation = :numeroAgregationTag";;
        $values = ['numeroAgregationTag' => $agregation];
        return self::execute($sql,$values)->rowCount() > 0;
    }
}