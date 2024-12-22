<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Moyenne;
use App\Jicursum\Modele\DataObject\Utilisateur;
use PDOException;

class EtudiantRepository extends UtilisateurRepository
{
    /*>>>===---Partie Caractéristiques---===<<<*/
    public function construireDepuisTableauSQL(array $objetFormatTableau): Etudiant
    {
        return new Etudiant(
            $objetFormatTableau["loginUtilisateur"],
            $objetFormatTableau["mdpUtilisateur"],
            $objetFormatTableau["numEtudiant"],
            $objetFormatTableau["nomEtudiant"],
            $objetFormatTableau["prenomEtudiant"],
            $objetFormatTableau["parcoursEtudiant"],
            $objetFormatTableau["emailUtilisateur"],
            $objetFormatTableau["emailAValiderUtilisateur"],
            $objetFormatTableau["nonceUtilisateur"],
        );
    }

    protected function getNomsColonnesRead(): array
    {
        return array_merge(["numEtudiant", "nomEtudiant", "prenomEtudiant","parcoursEtudiant"], parent::getNomsColonnesRead());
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
        return ["loginEtudiant", "numEtudiant", "nomEtudiant", "prenomEtudiant","parcoursEtudiant", "emailUtilisateur","emailAValiderUtilisateur","nonceUtilisateur"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Etudiant $objet */
        return [
            "loginEtudiantTag" => $objet->getLogin(),
            "numEtudiantTag" => $objet->getNumEtudiant(),
            "nomEtudiantTag" => $objet->getNomEtudiant(),
            "prenomEtudiantTag" => $objet->getPrenomEtudiant(),
            "mailEtudiantTag" => $objet->getEmail(),
            "emailAValiderEtudiant" => $objet->getEmailAValider(),
            "nonceEtudiant" => $objet->getNonce(),
            "parcoursEtudiant" => $objet->getParcoursEtudiant()
        ];
    }
    ////////////////////////////////////

    public function recupererDemandesEtudiant(string $loginEtudiant): array
    {
        $sql = "SELECT loginEcoleDemande FROM DemandesAutorisation WHERE loginEtudiantDemande=:loginEtudiantTag";
        $loginsEcolesDemandantAccess = self::fetchAll($sql, ["loginEtudiantTag" => $loginEtudiant]);
        $loginsEcoles = array_column($loginsEcolesDemandantAccess, "loginEcoleDemande");

        $ecoles = [];
        foreach ($loginsEcoles as $loginEcole) {
            $ecoles[] = (new EcoleRepository())->recupererParClePrimaire($loginEcole);
        }
        return $ecoles;
    }

    public static function refuserDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool
    {
        return self::supprimerDemandeAccesprofil($etudiant, $ecole);
    }

    public static function accepterDemandeAccesProfil(Etudiant $etudiant, Ecole $ecole): bool
    {
        if (!self::supprimerDemandeAccesprofil($etudiant, $ecole)) {
            return false;
        }

        $sql = "INSERT INTO Autorisations (loginEtudiantAutorisation, loginEcoleAutorisation) VALUES (:loginEtudiant, :loginEcole)";
        $values = [
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        ];
        self::execute($sql, $values);
        return true;
    }

    private static function supprimerDemandeAccesprofil(Etudiant $etudiant, Ecole $ecole): bool
    {
        $sql = "DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtudiant AND loginEcoleDemande = :loginEcole";
        $values = [
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        ];
        try {
            return self::execute($sql,$values) != 0;
        } catch (PDOException $erreur) {
            MessageFlash::ajouter("warning","Erreur lors de la supression de la demande");
            return false;
        }
    }

    public static function recupererPoursuitesEtudes(Etudiant $etudiant): array
    {
        $sql = "SELECT nomPoursuiteEtude, labelAvisEtudiant, estDefinitif FROM VueEtudiantsAvis
                WHERE loginEtudiant=:loginEtudiant";
        $avisPoursuitesFormatTableau = self::fetchAll($sql,["loginEtudiant" => $etudiant->getLogin()]);

        $avisPoursuitesEtudes = [];
        foreach ($avisPoursuitesFormatTableau as $avisPoursuiteFormatTableau) {
            $poursuite = [
                $avisPoursuiteFormatTableau["nomPoursuiteEtude"],
                $avisPoursuiteFormatTableau["labelAvisEtudiant"],
                $avisPoursuiteFormatTableau["estDefinitif"] == true,
            ];
            $avisPoursuitesEtudes[] = $poursuite;
        }
        return $avisPoursuitesEtudes;
    }


    public static function recupererMoyennes(Etudiant $etudiant) : array
    {
        $loginEtu = $etudiant->getLogin();
        $sql = "CALL recupererMoyennes('$loginEtu')";
        $moyennesFormatTableau = self::fetchAll($sql);

        $tabMoyennes = [];
        foreach ($moyennesFormatTableau as $moyenneFormatTableau) {
            $moyenne = new Moyenne(
                $loginEtu,
                $moyenneFormatTableau["numeroRessource"],
                $moyenneFormatTableau["nomRessource"],
                $moyenneFormatTableau["noteMoyenne"]
            );
            $tabMoyennes[] = $moyenne;
        }
        return $tabMoyennes;
    }

    public static function recupererInfosPdf(Etudiant $etudiant): array {
        $poursuites = self::recupererPoursuitesEtudes($etudiant);
        $avisPromotion = [];
        foreach ($poursuites as $poursuite) {
            $avisPromotion[$poursuite[0]] = self::recupererNbrAvisPromo($poursuite[0]);
        }

        $infos = [
            'nom'=>$etudiant->getNomEtudiant(),
            'prenom'=>$etudiant->getPrenomEtudiant(),
            'alternance'=>false,
            'parcours'=>$etudiant->getParcoursEtudiant(),
            'poursuitesAvis'=> $poursuites,
            'avisPromotion'=>$avisPromotion,];

        return $infos;
    }

    private static function recupererNbrAvisPromo(String $poursuite): array {
        $sql = "SELECT labelAvis, COUNT(loginEtudiantAvisEtudiant) AS nombre FROM Avis
                LEFT JOIN AvisEtudiant ON labelAvis = labelAvisEtudiant
                AND nomPoursuiteAvisEtudiant = :poursuite
                GROUP BY labelAvis
                ORDER BY labelAvis DESC";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(":poursuite" => $poursuite);
        $pdoStatement->execute($values);
        $resultats = $pdoStatement->fetchAll();
        $tableauResultat = [];

        foreach ($resultats as $ligne) {
            $tableauResultat[$ligne['labelAvis']] = $ligne['nombre'];
        }

        return $tableauResultat;
    }
}