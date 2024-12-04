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
OR emailUtilisateur LIKE :rechercheTag
OR numEtudiant LIKE :rechercheTag
OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag";
    }

    public static function countEtudiantRecherche(String $recherche)
    {
        $sql = "SELECT COUNT(*) FROM Etudiants e JOIN UtilisateurAvecEmail ue ON ue.loginUtilisateurEmail = e.loginEtudiant" .self::getWhereEtudiantRecherche();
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
        $sql = "SELECT * FROM Etudiants e JOIN Utilisateurs u ON e.loginEtudiant = u.loginUtilisateur 
                JOIN UtilisateurAvecEmail ue ON ue.loginUtilisateurEmail = e.loginEtudiant"
                . self::getWhereEtudiantRecherche()
                . " LIMIT $nbEtudiantPage OFFSET $offset;";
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

    public static function modifierMdp(Utilisateur $utilisateur, String $mdp): void{
        $sql = "UPDATE Utilisateurs SET mdpUtilisateur = :mdpTag WHERE loginUtilisateur = :loginTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "mdpTag" => $mdp,
            "loginTag" => $utilisateur->getLogin()
        );
        $pdoStatement->execute($values);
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
