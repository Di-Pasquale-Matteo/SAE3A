<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurEcole;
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
        $nomTable = $this->getNomTable();
        $nomClePrimaire = $this->getNomClePrimaire();
        return "JOIN $nomTable ON $nomTable.$nomClePrimaire = Utilisateurs.loginUtilisateur ";
    }

    protected function getNomsColonnesRead() : array
    {
        return ["loginUtilisateur", "mdpUtilisateur", "emailUtilisateur", "emailAValiderUtilisateur", "nonceUtilisateur"];
    }

    protected function getRequeteRead(): String {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = $this->getJointuresRead();
        return "SELECT $nomsColonnes FROM Utilisateurs $jointures";
    }

    public function ajouter(Utilisateur $objet): void{
        $sql = "INSERT INTO Utilisateurs (loginUtilisateur, mdpUtilisateur, emailUtilisateur, emailAValiderUtilisateur, nonceUtilisateur)
        VALUES (:loginUtilisateur, :mdpUtilisateur, :emailUtilisateur, :emailAValiderUtilisateur, :nonceUtilisateur)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginUtilisateur" => $objet->getLogin(),
            "mdpUtilisateur" => $objet->getMdp(),
            "emailUtilisateur" => $objet->getEmail(),
            "emailAValiderUtilisateur" => $objet->getEmailAValider(),
            "nonceUtilisateur" => $objet->getNonce(),
        );
        $pdoStatement->execute($values);
        parent::ajouter($objet);
    }

    ///////////////////////////////////////////
    public static function recupererTypeUtilisateurParLogin(String $login): ?String
    {
        $sql = "SELECT recupererTypeUtilisateur(:login) AS nomTable";
        $values = ["login" => $login];
        try {
            $resultat = self::fetchSingle($sql, $values);
        }
        catch (\PDOException $e) {
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            MessageFlash::ajouter('warning', "Pas d'utilisateur trouvé avec ce login");
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut", $type);
        }

        return $resultat["nomTable"];
    }

    public static function recupererAvisPossibles(): array
    {
        $avisPossibles = self::fetchAll("SELECT labelAvis FROM Avis");
        return array_column($avisPossibles, 'labelAvis');
    }

    public static function recupererNomsPoursuitesEtude(): array
    {
        return AbstractRepository::fetchAll("SELECT nomPoursuiteEtude FROM PoursuitesEtudes");
    }

    public static function construireNoteAgregation(array $etudiantFormatTableau, array $agregations): NoteAgregationsEtudiant
    {
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->construireDepuisTableauSQL($etudiantFormatTableau);
        $noteAgregEtudiant = new NoteAgregationsEtudiant($etudiant);

        if (ConnexionUtilisateur::getTypeUtilisateurConnecte()=='Ecole' && !ControleurEcole::possedeAutorisationAccesCompteEtudiant($etudiant->getLogin())){
            return $noteAgregEtudiant;
        }

        $sql = "SELECT resultat, coefficientTotal, nbRegroupementManquant FROM AgregationEtudiant 
                    WHERE loginEtudiant = :loginTag AND numeroAgregation = :numAgregationTag";

        $values['loginTag'] = $etudiant->getLogin();
        foreach ($agregations as $agregation) {
            $values['numAgregationTag'] = $agregation->getNumero();
            $agregEtudiantFormatTableau = self::fetchSingle($sql, $values);

            $agregEtudiant = AgregationEtudiantRepository::construireAgregationEtudiant($agregation, $agregEtudiantFormatTableau);
            $noteAgregEtudiant->ajouterAgregationEtudiant($agregEtudiant);
        }

        return $noteAgregEtudiant;
    }

    public static function modifierMdp(Utilisateur $utilisateur, String $mdp): void{
        $sql = "UPDATE Utilisateurs SET mdpUtilisateur = :mdpTag WHERE loginUtilisateur = :loginTag";
        $values = array(
            "mdpTag" => $mdp,
            "loginTag" => $utilisateur->getLogin()
        );
        AbstractRepository::execute($sql,$values);
    }

}
