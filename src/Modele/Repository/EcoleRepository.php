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
        return ["loginEcole", "mdpEcole", "emailEcole", "emailAValiderEcole", "nonceEcole"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Ecole $objet Permet de préciser la spécialisation */
        return array(
            "loginTag" => $objet->getLogin(),
            "mdpTag" => $objet->getMdp(),
            "emailTag" => $objet->getEmail(),
            "emailAValiderTag" => $objet->getEmailAValider(),
            "nonceTag" => $objet->getNonce(),
        );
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
                MessageFlash::ajouter('warning', 'Erreur lors de la création de la demande');
            }
            ControleurEcole::redirectionVersActionURL('afficherFormulaireCreationCompte', 'utilisateur');
        }
    }

    public static function refuserDemande(Ecole $ecole): void
    {
        $sql = "Call refuserDemandeCreationCompte(:login);";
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

    public static function recupererDemandesEcoles(): array
    {
        $sql = "SELECT * from SAE3A_Q1D.CompteEnAttente WHERE type = 'Ecole'";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauEcole = array();
        foreach ($pdoStatement as $ecoleFormatTableau) {
            $tableauEcole[] = self::construireDepuisTableauSQLAttente($ecoleFormatTableau);
        }
        return $tableauEcole;
    }

    public static function construireDepuisTableauSQLAttente(array $ecoleFormatTableau): Ecole
    {
        return new Ecole($ecoleFormatTableau["loginCompteAttente"],
            $ecoleFormatTableau["mdpCompteAttente"],
            $ecoleFormatTableau["emailCompteAttente"],
            $ecoleFormatTableau["emailAValiderCompteAttente"],
            $ecoleFormatTableau["nonceCompteAttente"]
        );
    }

    public function construireDepuisTableauSQL(array $objetFormatTableau): Ecole
    {
        return new Ecole($objetFormatTableau['loginEcole'],
            $objetFormatTableau['mdpEcole'],
            $objetFormatTableau['emailEcole'],
            $objetFormatTableau['emailAValiderEcole'],
            $objetFormatTableau['nonceEcole']
        );
    }

    public static function recupererDemandesEcoleParLogin(string $login): ?Ecole
    {
        $sql = "SELECT * FROM SAE3A_Q1D.CompteEnAttente WHERE loginCompteAttente = :loginTag AND type = 'Ecole'";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $login,
        );
        $pdoStatement->execute($values);
        $ecoleFormatTableau = $pdoStatement->fetch();
        if (!$ecoleFormatTableau) {
            return null;
        } else {
            return self::construireDepuisTableauSQLAttente($ecoleFormatTableau);
        }
    }

    public static function recupererEcoleParLogin(string $login): ?Ecole
    {
        $sql = "SELECT * FROM SAE3A_Q1D.Ecoles WHERE loginEcole = :loginTag";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $login,
        );
        $pdoStatement->execute($values);
        $ecoleFormatTableau = $pdoStatement->fetch();
        if (!$ecoleFormatTableau) {
            return null;
        } else {
            /** @return Ecole */
            return (new self)->construireDepuisTableauSQL($ecoleFormatTableau);
        }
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

    public function getTagEmail(): array
    {
        return array(
            "tagEmail" => 'emailEcole',
            "tagEmailAValider" => 'emailAValiderEcole',
            "tagNonce" => 'NonceEcole',
            "tagLogin" => self::getNomClePrimaire()
        );
    }

    public function getTagEmailUtilisateurEmail(string $login): array
    {
        if ($this->estCompteAttente($login)) {
            return array(
                "tagEmail" => 'emailCompteAttente',
                "tagEmailAValider" => 'emailAValiderCompteAttente',
                "tagNonce" => 'nonceCompteAttente',
                "tagLogin" => 'loginCompteAttente'

            );
        }
        return self::getTagEmail();
    }

    public function recupererParClePrimaire(string $clePrimaire): Ecole
    {
        if (self::estCompteAttente($clePrimaire)) {
            return self::recupererDemandesEcoleParLogin($clePrimaire);
        }
        /** @var Ecole $ecole */
        $ecole = parent::recupererParClePrimaire($clePrimaire);
        return $ecole;
    }

    public function getNomTableUtilisateurEmail(string $login): string
    {
        if (self::estCompteAttente($login)) {
            return 'CompteEnAttente';
        }
        return $this->getNomTable();

    }

    public function estCompteAttente(string $login): bool
    {
        $sql = "SELECT * FROM SAE3A_Q1D.CompteEnAttente WHERE loginCompteAttente = :login";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "login" => $login
        );
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount() > 0;
    }

    public static function aAccesProfil(Etudiant $etudiant, Ecole $ecole): bool
    {
        $sql = "SELECT * FROM SAE3A_Q1D.Autorisations WHERE loginEtudiantAutorisation = :loginEtudiant AND loginEcoleAutorisation = :loginEcole";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        echo $values["loginEtudiant"] . "   " . $values["loginEcole"];
        return $pdoStatement->execute($values);
    }

}