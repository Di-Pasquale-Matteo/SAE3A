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

    public static function creerDemande(Ecole $ecole): void
    {
        $sql = "CALL insererDemandeCreationCompteEcole(:login, :mdp, :emailAValider, :nonce)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $ecole->getLogin(),
            "mdp" => $ecole->getMdp(),
            "emailAValider" => $ecole->getEmailAValider(),
            "nonce" => $ecole->getNonce(),
        );

        try {
            $pdoStatement->execute($values);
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
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "login" => $ecole->getLogin()
        );
        $pdoStatement->execute($values);
    }

    public static function accepterDemande(Ecole $ecole): void
    {
        $sql = "CALL accepterDemandeCreationCompte(:login);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "login" => $ecole->getLogin()
        );
        $pdoStatement->execute($values);
    }

    public function recupererDemandesEcoles(): array
    {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = parent::getJointuresRead() . "JOIN CompteEnAttente c ON c.loginCompteAttente = Utilisateurs.loginUtilisateur ";

        $sql = "SELECT $nomsColonnes FROM Utilisateurs $jointures";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauEcole = array();
        foreach ($pdoStatement as $ecoleFormatTableau) {
            $tableauEcole[] = self::construireDepuisTableauSQL($ecoleFormatTableau);
        }
        return $tableauEcole;
    }

    public function recupererDemandesEcoleParLogin(String $login) : ?Ecole{
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = "JOIN CompteEnAttente c ON c.loginCompteAttente = Utilisateurs.loginUtilisateur " . parent::getJointuresRead();

        $sql= "SELECT $nomsColonnes FROM Utilisateurs $jointures WHERE loginUtilisateur = :loginTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $login,
        );
        $pdoStatement->execute($values);
        $ecoleFormatTableau = $pdoStatement->fetch();
        if (!$ecoleFormatTableau) {
            return null;
        }
        else{
            return self::construireDepuisTableauSQL($ecoleFormatTableau);
        }
    }

    /**
     * @param array $ecoleFormatTableau
     * @return Ecole
     */
    public function construireDepuisTableauSQL(array $ecoleFormatTableau): Ecole
    {
        return new Ecole($ecoleFormatTableau["loginUtilisateur"],
            $ecoleFormatTableau["mdpUtilisateur"],
            $ecoleFormatTableau["emailUtilisateur"],
            $ecoleFormatTableau["emailAValiderUtilisateur"],
            $ecoleFormatTableau["nonceUtilisateur"]
        );
    }

    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): void
    {
        $sql = "CALL demanderAccesProfil(:loginEtudiant, :loginEcole)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        try {
            $pdoStatement->execute($values);
        } catch (\PDOException $erreur) {
            MessageFlash::ajouter("warning", "erreur lors la demande d'acces a un profil");
            ControleurEcole::redirectionVersActionURL("afficherListe", "ecole");
        }
        MessageFlash::ajouter("success", "Demande envoyé avec succés");
        Email::envoiEmailDemandeAccesCompte($etudiant, $ecole);
    }

    public function recupererLoginsEtudiantAccessible(string $loginEcole): array
    {
        $sql = "CALL recupererLoginEtudiantAccessible(:loginEcole)";  // le nom de la procédure n'est pas changé car pas accès a phpMyAdmin
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEcole" => $loginEcole
        );
        try {
            $pdoStatement->execute($values);

            $tableauLoginsEtudiant = array();
            foreach ($pdoStatement as $loginEtudiantFormatTableau) {
                $tableauLoginsEtudiant[] = $loginEtudiantFormatTableau["loginEtudiantAutorisation"];
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() == 45000) {
                MessageFlash::ajouter("warning", "Login ecole incorrect lors de la récupérations des compte accessible");
                ControleurEcole::redirectionVersActionURL("authentification", "utilisateur");
            } else {
                MessageFlash::ajouter("warning", "Login ecole incorrect lors de la récupérations des compte accessible");
                ControleurEcole::redirectionVersActionURL("authentification", "utilisateur");
            }
        }
        return $tableauLoginsEtudiant;
    }

}