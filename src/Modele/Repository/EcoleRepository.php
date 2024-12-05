<?php

namespace App\Jicursum\Modele\Repository;


use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Administrateur;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use PDOException;

class EcoleRepository extends UtilisateurAvecEmailRepository
{

    /*>>>===---Partie Caractéristiques---===<<<*/
    public function getNomTable(): string
    {
        return "Ecoles";
    }

    public function getNomClePrimaire(): string
    {
        return "loginEcole";
    }

    protected function getNomsColonnes(): array
    {
        return ["loginEcole"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Ecole $objet Permet de préciser la spécialisation */
        return array(
            "loginTag"=>$objet->getLogin(),
        );
    }

    protected function getJointuresRead() : String
    {
        return "JOIN Ecoles e ON e.loginEcole = Utilisateurs.loginUtilisateur ".parent::getJointuresRead();
    }
    /////////////////////////////////////////////////

    public static function creerDemande(Ecole $ecole): void
    {
        $sql = "CALL insererDemandeCreationCompteEcole(:login, :mdp, :emailAValider, :nonce)";
        $values = [
            "login" => $ecole->getLogin(),
            "mdp" => $ecole->getMdp(),
            "emailAValider" => $ecole->getEmailAValider(),
            "nonce" => $ecole->getNonce()
        ];

        try {
            self::execute($sql,$values);
        } catch (PDOException $e) {
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("info", "Demande refusé: Login déja utilisé");
            } else {
                MessageFlash::ajouter('warning',$e->getMessage().'Erreur lors de la création de la demande');
            }
            ControleurEcole::redirectionVersActionURL('afficherFormulaireCreationCompte', 'utilisateur');
        }
    }

    public static function refuserDemande(Ecole $ecole): void{
        $sql = "DELETE FROM CompteEnAttente WHERE loginCompteAttente = :login; DELETE FROM UtilisateurAvecEmail WHERE loginUtilisateurEmail = :login";
        self::execute($sql,["login" => $ecole->getLogin()]);
    }

    public static function accepterDemande(Ecole $ecole): void
    {
        $sql = "CALL accepterDemandeCreationCompte(:login);";
        self::execute($sql,["login" => $ecole->getLogin()]);
    }

    public function recupererDemandesEcoles(): array
    {
        $ecolesEnAttenteFormatTableau = self::fetchAll($this->getSelectComptesEnAttente());
        return self::construireListeDepuisTableauSQL($ecolesEnAttenteFormatTableau);
    }

    public function recupererDemandesEcoleParLogin(String $login) : ?Ecole{
        $sql = $this->getSelectComptesEnAttente() . " WHERE loginUtilisateur = :loginTag";
        $ecoleFormatTableau = self::fetchSingle($sql,["loginTag" => $login]);
        return !$ecoleFormatTableau ? null : self::construireDepuisTableauSQL($ecoleFormatTableau);
    }

    private function getSelectComptesEnAttente(): string
    {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = parent::getJointuresRead() . "JOIN CompteEnAttente c ON c.loginCompteAttente = Utilisateurs.loginUtilisateur ";
        return "SELECT $nomsColonnes FROM Utilisateurs $jointures";
    }

    public function construireDepuisTableauSQL(array $objetFormatTableau): Ecole
    {
        return new Ecole($objetFormatTableau["loginUtilisateur"],
            $objetFormatTableau["mdpUtilisateur"],
            $objetFormatTableau["emailUtilisateur"],
            $objetFormatTableau["emailAValiderUtilisateur"],
            $objetFormatTableau["nonceUtilisateur"]
        );
    }

    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): void
    {
        $sql = "CALL demanderAccesProfil(:loginEtudiant, :loginEcole)";
        $values = [
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        ];
        try {
            self::execute($sql,$values);
        } catch (PDOException $erreur) {
            MessageFlash::ajouter("warning", "erreur lors la demande d'acces a un profil");
            ControleurEcole::redirectionVersActionURL("afficherListe", "ecole");
        }
        MessageFlash::ajouter("success", "Demande envoyé avec succés");
        Email::envoiEmailDemandeAccesCompte($etudiant, $ecole);
    }

    public function recupererLoginsEtudiantAccessible(string $loginEcole): array
    {
        $sql = "CALL recupererLoginEtudiantAccessible(:loginEcole)";  // le nom de la procédure n'est pas changé, car pas accès a phpMyAdmin
        $loginsEtudiantsAccessible = [];
        try {
            $loginsEtudiantsAccessible = self::fetchAll($sql,["loginEcole" => $loginEcole]);
        } catch (PDOException $exception) {
            MessageFlash::ajouter("warning", "Login ecole incorrect lors de la récupérations des compte accessible");
            ControleurEcole::redirectionVersActionURL("authentification", "utilisateur");
        }
        return array_column($loginsEtudiantsAccessible, 'loginEtudiantAutorisation');
    }

}