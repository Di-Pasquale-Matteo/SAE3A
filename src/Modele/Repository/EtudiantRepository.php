<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Moyenne;
use App\Jicursum\Modele\DataObject\Utilisateur;
use PDOException;

class EtudiantRepository extends UtilisateurAvecEmailRepository
{
    public function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur
    {
        return new Etudiant(
            $utilisateurFormatTableau["loginUtilisateur"],
            $utilisateurFormatTableau["mdpUtilisateur"],
            $utilisateurFormatTableau["numEtudiant"],
            $utilisateurFormatTableau["nomEtudiant"],
            $utilisateurFormatTableau["prenomEtudiant"],
            $utilisateurFormatTableau["parcoursEtudiant"],
            $utilisateurFormatTableau["emailUtilisateur"],
            $utilisateurFormatTableau["emailAValiderUtilisateur"],
            $utilisateurFormatTableau["nonceUtilisateur"],
        );
    }

    protected function getNomsColonnesRead(): array
    {
        return array_merge(["numEtudiant", "nomEtudiant", "prenomEtudiant","parcoursEtudiant"], parent::getNomsColonnesRead());
    }

    protected function getJointuresRead() : String
    {
        return "JOIN Etudiants e ON e.loginEtudiant = Utilisateurs.loginUtilisateur ".parent::getJointuresRead();
    }

    public function getNomTable(): string
    {
        return "Etudiants";
    }

    public function getNomClePrimaire(): string
    {
        return "loginEtudiant";
    }

    protected function getNomsColonnes(): array
    {
        return ["loginEtudiant", "numEtudiant", "nomEtudiant", "prenomEtudiant","parcoursEtudiant"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Etudiant $objet */
        return array(
            "loginEtudiantTag" => $etudiant->getLogin(),
            "numEtudiantTag" => $etudiant->getNumEtudiant(),
            "nomEtudiantTag" => $etudiant->getNomEtudiant(),
            "prenomEtudiantTag" => $etudiant->getPrenomEtudiant(),
            "mailEtudiantTag" => $etudiant->getEmail(),
            "emailAValiderEtudiant" => $etudiant->getEmailAValider(),
            "nonceEtudiant" => $etudiant->getNonce(),
            "parcoursEtudiant" => $etudiant->getParcoursEtudiant()
        );
    }

    public function recupererDemandesEtudiant(string $loginEtudiant): array
    {
        $sql = "SELECT loginEcoleDemande FROM DemandesAutorisation WHERE loginEtudiantDemande=:loginEtudiantTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiantTag" => $loginEtudiant,
        );
        $pdoStatement->execute($values);
        $tableau = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $tableau[] = $objetFormatTableau["loginEcoleDemande"];
        }
        $ecoles = [];
        foreach ($tableau as $loginEcole) {
            $ecoles[]=(new EcoleRepository())->recupererParClePrimaire($loginEcole);
        }
        return $ecoles;
    }

    public static function refuserDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool
    {
        return self::supprimerDemandeAccesprofil($etudiant, $ecole);
    }

    public static function accepterDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool
    {
        if (self::supprimerDemandeAccesprofil($etudiant, $ecole)) {
            $sql = "INSERT INTO SAE3A_Q1D.Autorisations (loginEtudiantAutorisation, loginEcoleAutorisation) VALUES (:loginEtudiant, :loginEcole)";
            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
            $values = array(
                "loginEtudiant" => $etudiant->getLogin(),
                "loginEcole" => $ecole->getLogin()
            );
            $pdoStatement->execute($values);
            return true;
        } else {
            return false;
        }
    }

    private static function supprimerDemandeAccesprofil(Etudiant $etudiant, Ecole $ecole): bool
    {
        $sql = "DELETE FROM SAE3A_Q1D.DemandesAutorisation WHERE loginEtudiantDemande = :loginEtudiant AND loginEcoleDemande = :loginEcole";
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
            MessageFlash::ajouter("warning","Erreur lors de la supression de la demande");
            return false;
        }
        return true;
    }

    public function recupererPoursuitesEtudes(Etudiant $etudiant): array
    {
        $sql = "SELECT nomPoursuiteEtude, labelAvisEtudiant, estDefinitif FROM SAE3A_Q1D.VueEtudiantsAvis
        WHERE loginEtudiant=:loginEtudiant";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
        );

        $pdoStatement->execute($values);

        $tableauAvisEtudiant = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $avisEtudiant = array(
                $objetFormatTableau[0],
                $objetFormatTableau[1],
                $objetFormatTableau[2] == 1,
            );
            $tableauAvisEtudiant[] = $avisEtudiant;
        }

        return $tableauAvisEtudiant;
    }


    public static function recupererMoyennes(Etudiant $etudiant) : array
    {
        $sql = "CALL recupererMoyennes(:loginTag)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginTag" => $etudiant->getLogin()
        );
        $pdoStatement->execute($values);

        $tabMoyennes = [];
        foreach ($pdoStatement as $moyennesql) {
            $moyenne = new Moyenne(
                $etudiant->getLogin(),
                $moyennesql["numeroRessource"],
                $moyennesql["nomRessource"],
                $moyennesql["noteMoyenne"]
            );
            $tabMoyennes[] = $moyenne;
        }
        return $tabMoyennes;
    }

}