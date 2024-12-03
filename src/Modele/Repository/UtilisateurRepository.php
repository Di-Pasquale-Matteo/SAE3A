<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;

abstract class UtilisateurRepository extends AbstractRepository
{

    abstract public function getNomTable():String;

    abstract public function getNomClePrimaire(): string;

    protected abstract function getNomsColonnes(): array;

    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;

    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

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
        $sqlUtilisateur = "INSERT INTO SAE3A_Q1D.Utilisateurs (loginUtilisateur, mdpUtilisateur) VALUES (:loginUtilisateur, :mdpUtilisateur)";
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

    public function recuperer(): array{
        $sql = $this->getRequeteRead();
        $tableauUtilisateurs = self::fetchAll($sql);
        $utilisateurs = [];
        foreach ($tableauUtilisateurs as $utilisateurFormatTableau) {
            $utilisateurs[] = $this->construireDepuisTableauSQL($utilisateurFormatTableau);
        }
        return $utilisateurs;
    }

    protected function getRequeteRead(): String {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = $this->getJointuresRead();

        $sql = "SELECT $nomsColonnes FROM Utilisateurs $jointures";
        return $sql;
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
                OR emailUtilisateur LIKE :rechercheTag
                OR numEtudiant LIKE :rechercheTag
                OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
                OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag";
    }

    public static function countEtudiantRecherche(string $recherche)
    {
        $sql = "SELECT COUNT(*) FROM Etudiants e JOIN UtilisateurAvecEmail ue ON ue.loginUtilisateurEmail = e.loginEtudiant " .self::getWhereEtudiantRecherche();
        $values = ["rechercheTag" => "%".$recherche."%"];
        $resultat = self::fetchSingle($sql,$values);

        return $resultat["COUNT(*)"];
    }

    /** @return NoteAgregationsEtudiant[] */
    public static function recupererListeEtudiants(string $recherche, int $numeroPage, int $nbEtudiantPage): array
    {
        $offset = ($numeroPage-1)*$nbEtudiantPage;
        $sql = "SELECT * FROM Etudiants e JOIN Utilisateurs u ON e.loginEtudiant = u.loginUtilisateur 
                JOIN UtilisateurAvecEmail ue ON ue.loginUtilisateurEmail = e.loginEtudiant "
                . self::getWhereEtudiantRecherche()
                . " LIMIT $nbEtudiantPage OFFSET $offset;";
        $values = ["rechercheTag" => "%".$recherche."%"];
        $etudiantsFormatTableau = self::fetchAll($sql,$values);

        $agregations = ControleurUtilisateur::getAgregationsAccessible();
        $etudiants = [];
        foreach ($etudiantsFormatTableau as $etudiantFormatTableau) {
            $etudiants[] = self::construireNoteAgregation($etudiantFormatTableau,$agregations);
        }
        return $etudiants;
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
            $values = [
                'loginTag' => $login,
                'numAgregationTag' => $agregation->getNumero(),
            ];
            $agregEtudiantFormatTableau = self::fetchSingle($sql, $values);

            $agregEtudiant = AgregationEtudiantRepository::construireAgregationEtudiant($agregation, $agregEtudiantFormatTableau);
            $noteAgregEtudiant->ajouterAgregationEtudiant($agregEtudiant);
        }

        return $noteAgregEtudiant;
    }
}
