<?php

namespace App\Jicursum\Modele\Repository;


use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use PDOException;

class EcoleRepository extends UtilisateurRepository {

    protected function getNomTable(): string
    {
        return "Ecoles";
    }
    protected function getNomClePrimaire(): string
    {
        return "loginEcole";
    }
    protected function getNomsColonnes(): array
    {
        return ["loginEcole", "mdpEcole"];
    }
    protected function formatTableauSQL(Utilisateur $objet): array
    {
        /** @var Ecole $objet */
        return array(
            "loginTag"=>$objet->getLogin(),
            "mdpTag"=>$objet->getMdp(),
        );
    }

    public static function creerDemande(Ecole $ecole): void
    {
        $sql = "CALL insererDemandeCreationCompteEcole(:login, :mdp)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $ecole->getLogin(),
            "mdp" => $ecole->getMdp()
        );

        try {
            $pdoStatement->execute($values);
        }
        catch(PDOException $e){
            if ($e->getCode() == 45000){
                ControleurEcole::afficherErreur("Login déja utilisé");
            }
        }
    }

    public static function refuserDemande(Ecole $ecole): void{
        $sql = "SELECT refuserDemandeCreationCompte(:login);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "login" => $ecole->getLogin()
        );
        $pdoStatement->execute($values);
    }

    public static function accepterDemande(Ecole $ecole): void{
            $sql = "SELECT accepterDemandeCreationCompte(:login);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "login" => $ecole->getLogin()
        );
        $pdoStatement->execute($values);
    }

    public static function recupererDemandesEcoles(): array
    {
        $sql ="SELECT * from CompteEnAttente WHERE type = 'Ecole'";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $tableauEcole = array();
        foreach ($pdoStatement as $ecoleFormatTableau) {
            $tableauEcole[] = EcoleRepository::construireDepuisTableauSQLAttente($ecoleFormatTableau);
        }
        return $tableauEcole;
    }

    public static function construireDepuisTableauSQLAttente(array $ecoleFormatTableau): Ecole
    {
        return new Ecole($ecoleFormatTableau["loginCompteAttente"], $ecoleFormatTableau["mdpCompteAttente"]);
    }

    public function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur
    {
        $ecole = new Ecole($objetFormatTableau['loginEcole'],$objetFormatTableau['mdpEcole']);
        return $ecole;
    }

    public static function recupererDemandesEcoleParLogin(String $login) : ?Ecole{
        $sql= "SELECT * FROM CompteEnAttente WHERE loginCompteAttente = :loginTag AND type = 'Ecole'";
        // Préparation de la requête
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
            return EcoleRepository::construireDepuisTableauSQLAttente($ecoleFormatTableau);
        }
    }

    public static function recupererEcoleParLogin(string $login): ?Ecole
    {
        $sql = "SELECT * FROM Ecoles WHERE loginEcole = :loginTag";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $login,
        );
        $pdoStatement->execute($values);
        $ecoleFormatTableau = $pdoStatement->fetch();
        if (!$ecoleFormatTableau) {
            return null;
        } else{
            return (new EcoleRepository)->construireDepuisTableauSQL($ecoleFormatTableau);
        }
    }

    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        $sql = "CALL demanderAccesProfil(:loginEtudiant, :loginEcole)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        try {
            $pdoStatement->execute($values);
        }
        catch (\PDOException $erreur) {
            ControleurUtilisateur::afficherErreur("erreur lors la demande d'acces a un profil : ".$erreur->getMessage());
        }
        Email::envoiEmailDemandeAccesCompte($etudiant,$ecole);

        return true;
    }

    public function recupererLoginsEtudiantAccessible(String $loginEcole): array {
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
        }
        catch (PDOException $exception){
            if ($exception->getCode() == 45000) {
                ControleurEcole::afficherErreur("recuperation des comptes accessible pour une ecole : Login ecole incorrect");
            }
            else{
                ControleurEcole::afficherErreur($exception->getMessage());
            }
        }
        return $tableauLoginsEtudiant;
    }



}