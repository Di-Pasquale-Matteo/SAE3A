<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\CompteEnAttente;
use PDOException;

class CompteEnAttenteRepository extends UtilisateurRepository
{

    protected function construireDepuisTableauSQL(array $objetFormatTableau): CompteEnAttente
    {
        return new CompteEnAttente($objetFormatTableau["loginUtilisateur"],
            $objetFormatTableau["mdpUtilisateur"],
            $objetFormatTableau["emailUtilisateur"],
            $objetFormatTableau["emailAValiderUtilisateur"],
            $objetFormatTableau["nonceUtilisateur"],
            $objetFormatTableau["nomCompteAttente"],
            $objetFormatTableau["prenomCompteAttente"],
            $objetFormatTableau["formationRepresentee"],
            $objetFormatTableau["etablissementCompteAttente"],
        );
    }

    protected function getNomTable(): string
    {
        return "CompteEnAttente";
    }

    protected function getNomClePrimaire(): string
    {
        return "loginCompteAttente";
    }

    /**
     * @inheritDoc
     */
    protected function getNomsColonnes(): array
    {
        return ["loginCompteAttente","nomCompteAttente", "prenomCompteAttente", "formationRepresentee","etablissementCompteAttente"];
    }

    protected function getNomsColonnesRead(): array
    {
        return array_merge(["nomCompteAttente", "prenomCompteAttente", "formationRepresentee","etablissementCompteAttente"], parent::getNomsColonnesRead());
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var CompteEnAttente $objet */
        return ["loginCompteAttenteTag"=>$objet->getLogin()];
    }

    public static function creerDemande(CompteEnAttente $compteEnAttente): void
    {
        $sql = "CALL insererDemandeCreationCompteEcole(:login, :mdp, :emailAValider, :nonce, :nom, :prenom, :formation, :etablissement)";
        $values = [
            "login" => $compteEnAttente->getLogin(),
            "mdp" => $compteEnAttente->getMdp(),
            "emailAValider" => $compteEnAttente->getEmailAValider(),
            "nonce" => $compteEnAttente->getNonce(),
            "nom" => $compteEnAttente->getNomCompteAttente(),
            "prenom" => $compteEnAttente->getPrenomCompteAttente(),
            "formation" => $compteEnAttente->getFormation(),
            "etablissement" => $compteEnAttente->getEtablissementCompteAttente(),
        ];

        try {
            self::execute($sql,$values);
        } catch (PDOException $e) {
            if ($e->getCode() == 45000) {
                MessageFlash::ajouter("info", "Demande refusé: Login déja utilisé");
            } else {
                MessageFlash::ajouter('warning','Erreur lors de la création de la demande');
            }
            ControleurEcole::redirectionVersActionURL('afficherFormulaireCreationCompte', 'utilisateur');
        }
    }

    public static function refuserDemande(CompteEnAttente $compteEnAttente): void{
        $sql = "DELETE FROM Utilisateurs WHERE loginUtilisateur = :login";
        self::execute($sql,["login" => $compteEnAttente->getLogin()]);
    }

    public static function accepterDemande(CompteEnAttente $compteEnAttente): void
    {
        $sql = "CALL accepterDemandeCreationCompte(:login);";
        self::execute($sql,["login" => $compteEnAttente->getLogin()]);
    }

    public function recupererDemandesEcoles(): array
    {
        $ecolesEnAttenteFormatTableau = self::fetchAll($this->getSelectComptesEnAttente());
        return self::construireListeDepuisTableauSQL($ecolesEnAttenteFormatTableau);
    }

    public function recupererDemandesEcoleParLogin(String $login) : ?CompteEnAttente{
        $sql = $this->getSelectComptesEnAttente() . " WHERE loginUtilisateur = :loginTag";
        $ecoleFormatTableau = self::fetchSingle($sql,["loginTag" => $login]);
        return !$ecoleFormatTableau ? null : self::construireDepuisTableauSQL($ecoleFormatTableau);
    }

    private function getSelectComptesEnAttente(): string
    {
        $nomsColonnes = join(",",$this->getNomsColonnesRead());
        $jointures = "JOIN CompteEnAttente c ON c.loginCompteAttente = Utilisateurs.loginUtilisateur ";
        return "SELECT $nomsColonnes FROM Utilisateurs $jointures";
    }
}