<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Utilisateur;
use PDOStatement;

abstract class AbstractRepository
{

    /*>>>===---Méthodes Utilitaires---===<<<*/
    //DEBUG
    static function debugQuery($sql, $values): void
    {
        echo "<p>SQL : $sql</p>\n";
        foreach ($values as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>VALUES : $sql</p>\n";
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
     * Execute la requête sql avec values et ne retourne le $pdoStatement pour faire des méthodes dessus
     */
    protected static function execute(string $sql, array $params = []): PDOStatement|false
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($params);
        return $pdoStatement;
    }

    /**
     * @param array $objetsFormatTableau Liste après un select sur une table qui sont compatibles avec la méthode construireDepuisTableauSQL (array $objetFormatTableau)
     * @return AbstractDataObject[] Convertit l'entrée de format SQL en Objets
     */
    protected function construireListeDepuisTableauSQL(array $objetsFormatTableau): array
    {
        $listeObjets = [];
        foreach ($objetsFormatTableau as $objetFormatTableau) {
            $listeObjets[] = $this->construireDepuisTableauSQL($objetFormatTableau);
        }
        return $listeObjets;
    }

    /*>>>===---Méthodes du CRUD---===<<<*/
    /** CREATE */
    public function ajouter(Utilisateur $objet): void
    {
        $nomtable = $this->getNomTable();
        $nomsColonnes = join(",",$this->getNomsColonnes());
        $tagColonnes = ":" . join("Tag, :", $this->getNomsColonnes())."Tag";
        $sql = "INSERT INTO $nomtable ($nomsColonnes) VALUES ($tagColonnes)";
        $values = $this->formatTableauSQL($objet);
        self::execute($sql, $values);
    }

    /** READ */
    public function recupererParClePrimaire(string $clePrimaire):?AbstractDataObject{
        $sql = $this->getRequeteRead() . " WHERE ". $this->getNomClePrimaire() ." = :clePrimaireTag";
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
    public function recuperer(): array{
        $sql = $this->getRequeteRead();
        $tableauObjets = self::fetchAll($sql);
        $objets = [];
        foreach ($tableauObjets as $objetFormatTableau) {
            $objets[] = $this->construireDepuisTableauSQL($objetFormatTableau);
        }
        return $objets;
    }

    /** UPDATE
     * @param AbstractDataObject $objet
     * @return void
     */
    public function mettreAJour(AbstractDataObject $objet): void
    {
        $nomTable = $this->getNomTable();
        $nomsColonnes = join(",",$this->getNomsColonnes());
        $tagColonnes = ":" . join("Tag, :", $this->getNomsColonnes())."Tag";
        $clePrimaire = $this->getNomClePrimaire();

        $sql = "UPDATE $nomTable ($nomsColonnes) SET $tagColonnes
                WHERE $clePrimaire =:{$clePrimaire}Tag";
        $values = $this->formatTableauSQL($objet);
        self::execute($sql, $values);
    }

    /** DELETE
     * @param string $cle
     * @return void
     */
    public function supprimerParClePrimaire(string $cle): void
    {
        $nomTable = $this->getNomTable();
        $clePrimaire = $this->getNomClePrimaire();
        $sql = "DELETE FROM $nomTable WHERE $clePrimaire = :cle";
        self::execute($sql, ["cle" => $cle]);
    }

    /*>>>===---Partie Abstract---===<<<*/
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

    protected abstract function getNomsColonnesRead(): array;

    protected abstract function getNomTable(): string;

    protected abstract function getNomClePrimaire(): string;

    /** @return string[] */
    protected abstract function getNomsColonnes(): array;

    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;

    protected abstract function getRequeteRead(): String;
}