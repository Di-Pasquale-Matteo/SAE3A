<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Utilisateur;

abstract class UtilisateurRepository{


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
}
