<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\AgregationEtudiant;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;

abstract class UtilisateurRepository
{

    abstract public function getNomTable():String;

    abstract public function getNomClePrimaire(): string;

    protected abstract function getNomsColonnes(): array;

    protected abstract function formatTableauSQL(Utilisateur $objet): array;

    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur;

    public function recupererParClePrimaire(string $clePrimaire):?Utilisateur{
        $sql ="SELECT * FROM ".$this->getNomTable()." WHERE ".$this->getNomClePrimaire()." = :clePrimaireTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "clePrimaireTag" => $clePrimaire
        );
        $pdoStatement->execute($values);
        $objetFormatTableau = $pdoStatement->fetch();

        if (!$objetFormatTableau) {
            return null;
        } else {
            return $this->construireDepuisTableauSQL($objetFormatTableau);
        }
    }

    public static function recupererTypeUtilisateurParLogin(String $login): ?String
    {
        $sql = "SELECT recupererTypeUtilisateur(:login) AS nomTable";
        $pdostatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('login' => $login);
        try {
            $pdostatement->execute($values);
        }
        catch (\Exception $e) {
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter('warning', "Pas d'utilisateur trouvé avec ce login");
                ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut",$type);
            }
            MessageFlash::ajouter('warning', "Erreur lors de la récupération du type de l'utilisateur");
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut",$type);
        }

        $resultat = $pdostatement->fetch();
        return $resultat["nomTable"];
    }

    public static function recupererAvisPossibles(): array {
        $sql = "SELECT labelAvis FROM Avis";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauAvis = [];
        foreach ($pdoStatement as $objetFormatTableau){
            $avis =  $objetFormatTableau[0];
            $tableauAvis[] = $avis;
        }

        return $tableauAvis;
    }

    private static function getWhereEtudiantRecherche(): String{
        return "
WHERE loginEtudiant LIKE :rechercheTag
OR mailEtudiant LIKE :rechercheTag
OR numEtudiant LIKE :rechercheTag
OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag";
    }

    public static function countEtudiantRecherche(String $recherche)
    {
        $sql = "SELECT COUNT(*) FROM Etudiants " . self::getWhereEtudiantRecherche();
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "rechercheTag" => "%".$recherche."%",
        );
        $pdoStatement->execute($values);
        return ($pdoStatement->fetch())["COUNT(*)"];
    }


    /** @return NoteAgregationsEtudiant[]
     */
    public static function recupererListeEtudiants(string $recherche, int $numeroPage, int $nbEtudiantPage): array
    {
        $offset = ($numeroPage-1)*$nbEtudiantPage;
        $sql = "SELECT * FROM Etudiants " . self::getWhereEtudiantRecherche() . " LIMIT $nbEtudiantPage OFFSET $offset;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "rechercheTag" => "%".$recherche."%",
        );
        $pdoStatement->execute($values);

        /** @var Agregation[] $agregations */
        $agregations = ControleurUtilisateur::getAgregationsAccessible();

        $valuesAgregation = array();

        $tableauResultat = [];
        foreach ($pdoStatement as $etudiantFormatTableau) {
            /** @var Etudiant $etudiant */
            $etudiant = (new EtudiantRepository())->construireDepuisTableauSQL($etudiantFormatTableau);
            $tableauAgregation = new NoteAgregationsEtudiant($etudiant);

            $valuesAgregation["loginTag"] = $etudiant->getLogin();

            $sqlAgregation = "SELECT resultat, coefficientTotal, nbRegroupementManquant FROM AgregationEtudiant 
                              WHERE loginEtudiant = :loginTag AND numeroAgregation = :numAgregation";
            $pdoStatementAgregation = ConnexionBaseDeDonnees::getPdo()->prepare($sqlAgregation);

            foreach ($agregations as $agregation) {
                $valuesAgregation["numAgregation"] = $agregation->getNumero();
                $pdoStatementAgregation->execute($valuesAgregation);

                $donnesAgregation = AgregationEtudiantRepository::construireAgregationEtudiant($agregation, $pdoStatementAgregation->fetch());
                $tableauAgregation->ajouterAgregationEtudiant($donnesAgregation);
            }
            $tableauResultat[] = $tableauAgregation;
        }

        return $tableauResultat;
    }

    public function recuperer(): array
    {
        $sql = "SELECT * FROM " . static::getNomTable();
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        $tableau = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $tableau[] = $this->construireDepuisTableauSQL($objetFormatTableau);
        }

        return $tableau;
    }

    public static function creerAgregation(String $numeroRegroupement, ?String $nom, String $loginAuteur):void
    {
        AgregationRepository::creerAgregation($numeroRegroupement, $nom, $loginAuteur);
    }

    public static function supprimerAgregation(String $numeroAgregation):void
    {
        AgregationRepository::supprimerAgregation($numeroAgregation);
    }

    public static function ajouterRegroupementAgregation(String $numeroAgregation, String $numeroRegroupement, int $coefficient):void
    {
        AgregationRepository::ajouterRegroupementAgregation($numeroAgregation, $numeroRegroupement, $coefficient);
    }

    public static function supprimerRegroupementAgregation(String $numeroAgregation, String $numeroRegroupement):void
    {
        AgregationRepository::supprimerRegroupementAgregation($numeroAgregation, $numeroRegroupement);
    }

    public static function getAgregationsAccessible(String $loginUtilisateur): array
    {
        return AgregationRepository::getAgregationsAccessible($loginUtilisateur);
    }

    public static function recupererAgregation(String $numeroAgregation): Agregation{
        return AgregationRepository::recupererAgregation($numeroAgregation);
    }

    public static function recuperRegroupementsAgregation(String $numeroAgregation): array{
        return AgregationRepository::recuperRegroupementsAgregation($numeroAgregation);
    }

    public static function recupererRegroupementPossibleAjouter(String $numeroAgregation): array{
        return AgregationRepository::recupererRegroupementPossibleAjouter($numeroAgregation);
    }

    function debugQuery($sql, $params) {
        echo "<p>$sql</p>\n";
        foreach ($params as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }
}
