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

    /*>>>===---Partie Caractéristiques---===<<<*/
    protected function getJointuresRead() : String
    {
        return " ";
    }

    protected function getNomsColonnesRead() : array
    {
        return ["loginUtilisateur", "mdpUtilisateur"];
    }

    protected function getRequeteRead(): String {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = $this->getJointuresRead();

        $sql = "SELECT $nomsColonnes FROM Utilisateurs $jointures";
        return $sql;
    }

    ///////////////////////////////////////////
    public static function recupererTypeUtilisateurParLogin(String $login): ?String
    {
        $sql = "SELECT recupererTypeUtilisateur(:login) AS nomTable";
        $values = ["login" => $login];
        $resultat = self::fetchSingle($sql,$values);

        if (!$resultat) {
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            MessageFlash::ajouter('warning', "Pas d'utilisateur trouvé avec ce login");
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut", $type);
        }

        return $resultat["nomTable"];
    }

    public static function recupererAvisPossibles(): array
    {
        $avisPossibles = self::fetchAll("SELECT labelAvis FROM SAE3A_Q1D.Avis");
        return array_column($avisPossibles, 'labelAvis');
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
