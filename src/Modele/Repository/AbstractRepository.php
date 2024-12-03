<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\AbstractDataObject;

abstract class AbstractRepository
{

    /*>>>===---Méthodes Utilitaires---===<<<*/
    //DEBUG
    static function debugQuery($sql, $values): void
    {
        echo "<p>$sql</p>\n";
        foreach ($values as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }

    /**
     * Execute la requête $sql avec $values et retourne une ligne
     */
    protected static function fetchSingle(string $sql, array $values = []): ?array
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($values);
        return $pdoStatement->fetch() ?: null; //Si false, return null
    }

    /**
     * Execute la requête sql avec values et retourne toutes les lignes
     */
    protected static function fetchAll(string $sql, array $values = []): array
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($values);
        return $pdoStatement->fetchAll();
    }

    /**
     * Execute la requête sql avec values et ne retourne rien
     */
    protected static function execute(string $sql, array $params = []): void
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($params);
    }

    /*>>>===---Méthodes du CRUD---===<<<*/
    /** READ */
    public function recupererParClePrimaire(string $clePrimaire):?AbstractDataObject{
        $sql = $this->getRequeteRead() . " WHERE loginUtilisateur = :clePrimaireTag"; //changer le where quand refactor abstractRepository
        $values = ["clePrimaireTag" => $clePrimaire];
        $objetFormatTableau = self::fetchSingle($sql, $values);
        if (!$objetFormatTableau) {
            return null;
        } else {
            return $this->construireDepuisTableauSQL($objetFormatTableau);
        }
    }

    /** READ
     * @return AbstractDataObject[]
     */
    public function recuperer(): array
    {
        $table = $this->getNomTable();
        $sql = "SELECT * FROM $table";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        $tableau = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $tableau[] = $this->construireDepuisTableauSQL($objetFormatTableau);
        }
        return $tableau;
    }

    /*>>>===---Partie Abstract---===<<<*/
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

    protected abstract function getNomTable(): string;

    protected abstract function getNomClePrimaire(): string;

    /** @return string[] */
    protected abstract function getNomsColonnes(): array;

    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;
}