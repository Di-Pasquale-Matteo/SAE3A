<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Utilisateur;

abstract class UtilisateurRepository
{

    protected abstract function getNomTable():String;

    protected abstract function getNomClePrimaire(): string;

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

    public static function loginEstDisponible(Utilisateur $utilisateur): bool{
        $sql = "SELECT * FROM Utilisateurs WHERE login = :login";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $utilisateur->getLogin(),
        );
        $pdoStatement->execute($values);
        return !$pdoStatement->fetch();
    }

    public static function recupererTypeUtilisateurParLoginEtMdp(String $login, String $mdp): ?String
    {
        $sql = "SELECT recupererUtilisateur(:login, :mdp) AS nomTable";
        $pdostatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('login' => $login, 'mdp' => $mdp);
        $pdostatement->execute($values);

        $resultat = $pdostatement->fetch();
        return $resultat["nomTable"];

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
