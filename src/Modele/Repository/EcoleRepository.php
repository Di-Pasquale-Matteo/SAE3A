<?php

namespace App\Jicursum\Modele\Repository;


use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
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
        return ["loginEcole","nomEcole", "prenomEcole","formationRepresentee", "etablissement"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Ecole $objet Permet de préciser la spécialisation */
        return ["loginEcoleTag"=>$objet->getLogin()];
    }

    protected function getNomsColonnesRead(): array
    {
        return array_merge(["nomEcole", "prenomEcole", "formationRepresentee","etablissement"], parent::getNomsColonnesRead());
    }

    /////////////////////////////////////////////////



    public function construireDepuisTableauSQL(array $objetFormatTableau): Ecole
    {
        return new Ecole($objetFormatTableau["loginUtilisateur"],
            $objetFormatTableau["mdpUtilisateur"],
            $objetFormatTableau["emailUtilisateur"],
            $objetFormatTableau["emailAValiderUtilisateur"],
            $objetFormatTableau["nonceUtilisateur"],
            $objetFormatTableau["nomEcole"],
            $objetFormatTableau["prenomEcole"],
            $objetFormatTableau["formationRepresentee"],
            $objetFormatTableau["etablissement"],
        );
    }

    public static function demanderAccesProfil(Etudiant $etudiant, Ecole $ecole): void
    {
        $sql = "CALL demanderAccesProfil(:loginEtudiant, :loginEcole)";
        $values = [
            "loginEtudiant" => $etudiant->getLogin(),
            "loginEcole" => $ecole->getLogin()
        ];
        try {
            self::execute($sql,$values);
        } catch (PDOException $erreur) {
            MessageFlash::ajouter("warning", "erreur lors la demande d'acces a un profil");
            ControleurEcole::redirectionVersActionURL("afficherListe", "ecole");
        }
        MessageFlash::ajouter("success", "Demande envoyé avec succés");
        Email::envoiEmailDemandeAccesCompte($etudiant, $ecole);
    }

    public function recupererLoginsEtudiantAccessible(string $loginEcole): array
    {
        $sql = "CALL recupererLoginEtudiantAccessible(:loginEcole)";  // le nom de la procédure n'est pas changé, car pas accès a phpMyAdmin
        $loginsEtudiantsAccessible = [];
        try {
            $loginsEtudiantsAccessible = self::fetchAll($sql,["loginEcole" => $loginEcole]);
        } catch (PDOException $exception) {
            MessageFlash::ajouter("warning", "Login ecole incorrect lors de la récupérations des compte accessible");
            ControleurEcole::redirectionVersActionURL("authentification", "utilisateur");
        }
        return array_column($loginsEtudiantsAccessible, 'loginEtudiantAutorisation');
    }

}