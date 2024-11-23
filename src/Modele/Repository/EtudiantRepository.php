<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Moyenne;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\DataObject\UtilisateurAvecEmail;

class EtudiantRepository extends UtilisateurAvecEmailRepository
{
    public function construireDepuisTableauSQL(array $utilisateurFormatTableau): Utilisateur
    {
        return new Etudiant(
            $utilisateurFormatTableau["loginEtudiant"],
            $utilisateurFormatTableau["mdpEtudiant"],
            $utilisateurFormatTableau["numEtudiant"],
            $utilisateurFormatTableau["nomEtudiant"],
            $utilisateurFormatTableau["prenomEtudiant"],
            $utilisateurFormatTableau["mailEtudiant"],
            $utilisateurFormatTableau["emailAValiderEtudiant"],
            $utilisateurFormatTableau["nonceEtudiant"],
            $utilisateurFormatTableau["parcoursEtudiant"],
        );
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
        return ["loginEtudiant", "mdpEtudiant", "numEtudiant", "nomEtudiant", "prenomEtudiant","mailEtudiant","emailAValiderEtudiant","nonceEtudiant","parcoursEtudiant"];
    }

    protected function formatTableauSQL(Utilisateur $etudiant): array
    {
        /** @var Etudiant $etudiant */
        return array(
            "loginEtudiantTag" => $etudiant->getLogin(),
            "mdpEtudiantTag" => $etudiant->getMdp(),
            "numEtudiantTag" => $etudiant->getNumEtudiant(),
            "nomEtudiantTag" => $etudiant->getNomEtudiant(),
            "prenomEtudiantTag" => $etudiant->getPrenomEtudiant(),
            "mailEtudiantTag" => $etudiant->getEmail(),
            "emailAValiderEtudiant" => $etudiant->getEmailAValider(),
            "nonceEtudiant" => $etudiant->getNonce(),
            "parcoursEtudiant" => $etudiant->getParcoursEtudiant()
        );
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
            $ecoles[]=(new EcoleRepository())->recupererEcoleParLogin($loginEcole);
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
            MessageFlash::ajouter("warning","Erreur lors de la supression de la demande");
            return false;
        }
        return true;
    }

    public function recupererPoursuitesEtudes(Etudiant $etudiant): array {
        $sql = "SELECT nomPoursuiteAvisEtudiant, labelAvisEtudiant, estDefinitif FROM AvisEtudiant e
        JOIN Etudiants etu ON e.loginEtudiantAvisEtudiant = etu.loginEtudiant
        WHERE loginEtudiant=:loginEtudiant";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginEtudiant" => $etudiant->getLogin(),
        );

        $pdoStatement->execute($values);

        $tableauAvisEtudiant = [];
        foreach ($pdoStatement as $objetFormatTableau){
            $avisEtudiant = array(
                $objetFormatTableau[0],
                $objetFormatTableau[1],
                $objetFormatTableau[2],
            );
            $tableauAvisEtudiant[] = $avisEtudiant;
        }

        return $tableauAvisEtudiant;
    }


    public static function recupererEtudiantParLogin(string $login) : ?Etudiant {
        $sql = "SELECT * from Etudiants WHERE loginEtudiant = :loginTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "loginTag" => $login
        );
        $pdoStatement->execute($values);

        $etudiantFormatTableau = $pdoStatement->fetch();

        if (!$etudiantFormatTableau) return null;
        return (new EtudiantRepository())->construireDepuisTableauSQL($etudiantFormatTableau);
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

    public function getTagEmail(): array
    {
        return array(
            "tagEmail" => 'mailEtudiant',
            "tagEmailAValider" => 'emailAValiderEtudiant',
            "tagNonce" => 'NonceEtudiant'
        );
    }

    /** return un tableau de donneesEtudiant
     *  donneesEtudiant est un tableau contenant un étudiant ainsi qu'un tableau infoAgregation
     *  infoAgregation est un tableau contenant la note de l'agrégation et le nombre de valeurs manquante dans le compte de celle-ci
     * Ls agrégations sont dans l'ordre alphabétique de leur "numéro"
     *
     * ex avec $tableau = recupererListeEtudiants(quelconque):
     * - Pour récuperer le premier étudiant : $tableau[0][0]
     * - Pour récuperer sa note dans la premiere agrégation : $tableau[0][1][0][0]
     * - Pour récuper le nb de note manquante pour l'agrégation n°A de l'étudiant n°E : $tableau[E][1][A][1]
     */
    public function recupererListeEtudiants(string $recherche): array
    {
        $nomColonnesEtudiant = $this->getNomsColonnes();
        $sql = "SELECT * FROM Etudiants 
WHERE loginEtudiant LIKE :rechercheTag
OR mailEtudiant LIKE :rechercheTag
OR numEtudiant LIKE :rechercheTag
OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "rechercheTag" => "%".$recherche."%",
        );
        $pdoStatement->execute($values);

        $tableau = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $sqlAgregation = "SELECT resultat,nbRegroupementManquant FROM AgregationEtudiant WHERE loginEtudiant = :loginTag ORDER BY numeroAgregation";
            $pdoStatementAgregation = ConnexionBaseDeDonnees::getPdo()->prepare($sqlAgregation);
            $valuesAgregation = array("loginTag" => $objetFormatTableau["loginEtudiant"]);
            $pdoStatementAgregation->execute($valuesAgregation);
            $donneesAgregations = [];
            foreach($pdoStatementAgregation as $donnees){
                $agregation = [$donnees["resultat"],$donnees["nbRegroupementManquant"]];
                $donneesAgregations[] = $agregation;
            }

            $tableau[] = [$this->construireDepuisTableauSQL($objetFormatTableau), $donneesAgregations];
        }

        return $tableau;
    }

}