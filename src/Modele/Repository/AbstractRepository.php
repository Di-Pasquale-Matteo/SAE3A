<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\AbstractDataObject;

abstract class AbstractRepository
{

    /*>>>===---Méthodes Utilitaires---===<<<*/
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
    public function recupererParClePrimaire(string $cle): ?AbstractDataObject
    {
        $table = $this->getNomTable();
        $clePrimaire = $this->getNomClePrimaire();

        $sql = "SELECT * FROM $table WHERE $clePrimaire = :cle";
        $statement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(':cle' => $cle);
        $statement->execute($values);
        $objetFormatTableau = $statement->fetch();
        return $objetFormatTableau ? $this->construireDepuisTableauSQL($objetFormatTableau) : null;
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