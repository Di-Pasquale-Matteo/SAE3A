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