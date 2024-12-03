<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;

abstract class UtilisateurRepository extends AbstractRepository
{

    abstract public function getNomTable():String;

    abstract public function getNomClePrimaire(): string;

    protected abstract function getNomsColonnes(): array;

    protected abstract function formatTableauSQL(Utilisateur $objet): array;

    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur;

    protected function getJointuresRead() : String
    {
        return " ";
    }

    protected function getNomsColonnesRead() : array
    {
        return ["loginUtilisateur", "mdpUtilisateur"];
    }

    public function ajouter(Utilisateur $objet): void
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        // partie Utilisateur
        $sqlUtilisateur = "INSERT INTO Utilisateurs (loginUtilisateur, mdpUtilisateur) VALUES (:loginUtilisateur, :mdpUtilisateur)";
        $pdoStatementUtilisateur = $pdo->prepare($sqlUtilisateur);
        $valuesUtilisateur = array(
            "loginUtilisateur" => $objet->getLogin(),
            "mdpUtilisateur" => $objet->getMdp()
        );

        // partie Abstract
        $nomtable = $this->getNomTable();
        $nomsColonnes = join(",",$this->getNomsColonnes());
        $tagColonnes = ":" . join("Tag, :", $this->getNomsColonnes()) . "Tag";
        $sql = "INSERT INTO $nomtable ($nomsColonnes) VALUES ($tagColonnes)";
        $pdoStatement = $pdo->prepare($sql);
        $values = $this->formatTableauSQL($objet);

        $pdoStatement->execute($values);

    }

    public function recuperer(){
        $sql = $this->getRequeteRead();
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauUtilisateurs = [];
        foreach ($pdoStatement as $utilisateurFormatTableau) {
            $tableauUtilisateurs[] = $this->construireDepuisTableauSQL($utilisateurFormatTableau);
        }
        return $tableauUtilisateurs;
    }

    protected function getRequeteRead(): String {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = $this->getJointuresRead();

        $sql = "SELECT $nomsColonnes FROM Utilisateurs $jointures";
        return $sql;
    }

    public function recupererParClePrimaire(string $clePrimaire):?Utilisateur{
        $sql = $this->getRequeteRead() . " WHERE loginUtilisateur = :clePrimaireTag"; //changer le where quand refactor abstractRepository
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
        $resultat = self::fetchSingle($sql, ['login' => $login]);

        if (!$resultat) {
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            MessageFlash::ajouter('warning', "Pas d'utilisateur trouvé avec ce login");
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut", $type);
        }

        return $resultat["nomTable"];
    }

    public static function recupererAvisPossibles(): array
    {
        $resultat = self::fetchAll("SELECT labelAvis FROM SAE3A_Q1D.Avis");
        return array_column($resultat, 'labelAvis');
    }

    private static function getWhereEtudiantRecherche(): string
    {
        return "WHERE loginEtudiant LIKE :rechercheTag
                OR mailEtudiant LIKE :rechercheTag
                OR numEtudiant LIKE :rechercheTag
                OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
                OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag";
    }

    public static function countEtudiantRecherche(string $recherche)
    {
        $sql = "SELECT COUNT(*) FROM Etudiants e JOIN UtilisateurAvecEmail ue ON ue.loginUtilisateurEmail = e.loginEtudiant" .self::getWhereEtudiantRecherche();
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "rechercheTag" => "%".$recherche."%",
        );
        $pdoStatement->execute($values);
        return ($pdoStatement->fetch())["COUNT(*)"];
    }


    /** @return NoteAgregationsEtudiant[] */
    public static function recupererListeEtudiants(string $recherche, int $numeroPage, int $nbEtudiantPage): array
    {
        $offset = ($numeroPage-1)*$nbEtudiantPage;
        $sql = "SELECT * FROM Etudiants e JOIN Utilisateurs u ON e.loginEtudiant = u.loginUtilisateur 
                JOIN UtilisateurAvecEmail ue ON ue.loginUtilisateurEmail = e.loginEtudiant"
                . self::getWhereEtudiantRecherche()
                . " LIMIT $nbEtudiantPage OFFSET $offset;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "rechercheTag" => "%".$recherche."%",
        );
        $pdoStatement->execute($values);

        $agregations = ControleurUtilisateur::getAgregationsAccessible();
        $tableauResultat = [];
        foreach ($etudiants as $etudiant) {
            $tableauResultat[] = self::construireNoteAgregation($etudiant,$agregations);
        }
        return $tableauResultat;
    }

    private static function construireNoteAgregation(array $etudiantFormatTableau, array $agregations): NoteAgregationsEtudiant
    {
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->construireDepuisTableauSQL($etudiantFormatTableau);
        $noteAgregEtudiant = new NoteAgregationsEtudiant($etudiant);
        $login = $etudiant->getLogin();

        foreach ($agregations as $agregation) {
            $sql = "SELECT resultat, coefficientTotal, nbRegroupementManquant FROM SAE3A_Q1D.AgregationEtudiant 
                WHERE loginEtudiant = :loginTag AND numeroAgregation = :numAgregationTag";
            $agregEtudiantFormatTableau = self::fetchSingle($sql, [
                'loginTag' => $login,
                'numAgregationTag' => $agregation->getNumero(),
            ]);

            $agregEtudiant = AgregationEtudiantRepository::construireAgregationEtudiant($agregation, $agregEtudiantFormatTableau);
            $noteAgregEtudiant->ajouterAgregationEtudiant($agregEtudiant);
        }

        return $noteAgregEtudiant;
    }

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
}
