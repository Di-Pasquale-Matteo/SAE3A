<?php

namespace App\Jicursum\Modele\Repository;


use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;

class EcoleRepository{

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
        $sql = "SELECT insererDemandeCreationCompteEcole (:login, :mdp)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $ecole->getLogin(),
            "mdp" => $ecole->getMdp()
        );

        $pdoStatement->execute($values);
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

    protected static function construireDepuisTableauSQL(array $objetFormatTableau): Ecole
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
            return EcoleRepository::construireDepuisTableauSQL($ecoleFormatTableau);
        }
    }

    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        $sql = "INSERT INTO DemandesAutorisation (loginEtudiantDemande, loginEcoleDemande) VALUES (:loginEtudiant, :loginEcole)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        try {
            $pdoStatement->execute($values);
        }
        catch (\PDOException $erreur) {
            return false;
        }

        return true;
    }


}