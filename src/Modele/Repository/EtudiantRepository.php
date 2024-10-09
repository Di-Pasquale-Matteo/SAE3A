<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;

class EtudiantRepository extends UtilisateurRepository{

    protected function getNomTable(): string
    {
        return "Etudiants";
    }
    protected function getNomClePrimaire(): string
    {
        return "loginEtudiant";
    }

    protected function getNomsColonnes(): array
    {
        return ["loginEtudiant","mdpEtudiant","numEtudiant","nomEtudiant","prenomEtudiant","mailEtudiant"];
    }

    protected function formatTableauSQL(Utilisateur $objet): array
    {
        /** @var Etudiant $objet*/
        return array(
            "loginTag"=>$objet->getLogin(),
            "mdpTag"=>$objet->getMdp(),
            "numTag"=>$objet->getNum(),
            "nomTag"=>$objet->getNom(),
            "prenomTag"=>$objet->getPrenom(),
            "mailTag"=>$objet->getMail(),
        );
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Etudiant
    {
        $etudiant = new Etudiant($objetFormatTableau['loginEtudiant'],$objetFormatTableau['mdpEtudiant'],$objetFormatTableau['numEtudiant'],
            $objetFormatTableau['nomEtudiant'],$objetFormatTableau['prenomEtudiant'],$objetFormatTableau['mailEtudiant']);
        return $etudiant;
    }


    public function recupererDemandesEtudiant(string $loginEtudiant) : array
    {
        $sql = "SELECT loginEcoleDemande FROM DemandesAutorisation WHERE loginEtudiantDemande=:loginEtudiantTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiantTag"=>$loginEtudiant,
        );
        $pdoStatement->execute($values);
        $tableau = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $tableau[] = $objetFormatTableau["loginEcoleDemande"];
        }
        $ecoles=[];
        foreach ($tableau as $loginEcole) {
            $ecoles[]=(new EcoleRepository())->recupererParClePrimaire($loginEcole);
        }
        return $ecoles;
    }

    public static function refuserDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        return self::supprimerDemandeAccesprofil($etudiant, $ecole);
    }

    public static function accepterDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool {
        if (self::supprimerDemandeAccesprofil($etudiant, $ecole)) {
            $sql = "INSERT INTO Autorisations (loginEtudiantAutorisation, loginEcoleAutorisation) VALUES (:loginEtudiant, :loginEcole)";
            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
            $values = array(
                "loginEtudiant" => $etudiant->getLogin(),
                "loginEcole" => $ecole->getLogin()
            );
            $pdoStatement->execute($values);
            return true;
        }
        else{
            return false;
        }
    }

    private static function supprimerDemandeAccesprofil(Etudiant $etudiant, Ecole $ecole): bool
    {
        $sql = "DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtudiant AND loginEcoleDemande = :loginEcole";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        );
        $nbColonnes = $pdoStatement->rowCount();
        try {
            $pdoStatement->execute($values);
            if ($nbColonnes == $pdoStatement->rowCount()) {
                return false;
            }
        }
        catch (\PDOException $erreur) {
            return false;
        }
        return true;
    }


}