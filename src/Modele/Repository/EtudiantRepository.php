<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;

class EtudiantRepository extends UtilisateurRepository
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
        );
    }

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
        return ["loginEtudiant", "mdpEtudiant", "numEtudiant", "nomEtudiant", "prenomEtudiant","mailEtudiant"];
    }

    protected function formatTableauSQL(Etudiant $etudiant): array
    {
        /** @var Etudiant $etudiant */
        return array(
            "loginEtudiantTag" => $etudiant->getLogin(),
            "mdpEtudiantTag" => $etudiant->getMdp(),
            "numEtudiantTag" => $etudiant->getNumEtudiant(),
            "nomEtudiantTag" => $etudiant->getNomEtudiant(),
            "prenomEtudiantTag" => $etudiant->getPrenomEtudiant(),
            "mailEtudiantTag" => $etudiant->getMailEtudiant()
        );
    }
}