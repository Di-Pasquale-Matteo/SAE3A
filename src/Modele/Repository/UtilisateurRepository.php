<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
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
