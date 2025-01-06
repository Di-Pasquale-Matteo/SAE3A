<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Exceptions\AlreadyTakenException;
use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use PDOException;

class EcoleRepository extends UtilisateurRepository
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
        return ["loginEcoleTag"=>$objet->getLogin()];
    }

    /////////////////////////////////////////////////

    /**
     * @throws AlreadyTakenException
     * @throws DatabaseException
     */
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
            self::execute($sql, $values);
        } catch (PDOException $e) {
            if ($e->getCode() == 45000)
                throw new AlreadyTakenException("Demande refusée: Login déja utilisé");
            else
                throw new DatabaseException('Erreur lors de la création de la demande');
        }
    }

    public static function refuserDemande(Ecole $ecole): void{
        $sql = "DELETE FROM Utilisateurs WHERE loginUtilisateur = :login";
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

    public function recupererDemandesEcoleParLogin(string $login): ?Ecole
    {
        $sql = $this->getSelectComptesEnAttente() . " WHERE loginUtilisateur = :loginTag";
        $ecoleFormatTableau = self::fetchSingle($sql, ["loginTag" => $login]);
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

    /**
     * @throws DatabaseException
     */
    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): void
    {
        $sql = "CALL demanderAccesProfil(:loginEtudiant, :loginEcole)";
        $values = [
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        ];
        try {
            self::execute($sql, $values);
        } catch (PDOException) {
            throw new DatabaseException("Erreur lors la demande d'accès au profil.");
        }
    }

    /**
     * @throws IdNotFoundException
     */
    public function recupererLoginsEtudiantAccessible(string $loginEcole): array
    {
        $sql = "CALL recupererLoginEtudiantAccessible(:loginEcole)";
        try {
            $loginsEtudiantsAccessible = self::fetchAll($sql, ["loginEcole" => $loginEcole]);
        } catch (PDOException) {
            throw new IdNotFoundException("Le login d'école introuvable.");
        }
        return array_column($loginsEtudiantsAccessible, 'loginEtudiantAutorisation');
    }

}