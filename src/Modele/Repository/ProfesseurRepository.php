<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\AbstractDataObject;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Professeur;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

class ProfesseurRepository extends UtilisateurRepository
{

    /*>>>===---Partie Caractéristiques---===<<<*/
    protected function construireDepuisTableauSQL(array $objetFormatTableau): Professeur
    {
        return new Professeur(
            $objetFormatTableau['loginUtilisateur'],
            $objetFormatTableau['mdpUtilisateur'],
            $objetFormatTableau['nomProfesseur'],
            $objetFormatTableau['prenomProfesseur'],
            $objetFormatTableau["emailUtilisateur"],
            $objetFormatTableau["emailAValiderUtilisateur"],
            $objetFormatTableau["nonceUtilisateur"]
        );
    }

    protected function getNomsColonnesRead(): array
    {
        return array_merge(["numEtudiant", "nomEtudiant", "prenomEtudiant","parcoursEtudiant"], parent::getNomsColonnesRead());
    }

    protected function getNomTable(): string
    {
        return "Professeurs";
    }

    protected function getNomClePrimaire(): string
    {
        return "loginProfesseur";
    }

    protected function getNomsColonnes(): array
    {
        return ['loginUtilisateur', 'mdpUtilisateur', 'nomProfesseur', 'prenomProfesseur',"emailUtilisateur","emailAValiderUtilisateur","nonceUtilisateur"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Professeur $objet */
        return [
            'loginUtilisateurTag' => $objet->getLogin(),
            'mdpUtilisateurTag' => $objet->getMdp(),
            'nomProfesseurTag' => $objet->getNomProfesseur(),
            'prenomProfesseurTag' => $objet->getPrenomProfesseur(),
            'emailUtilisateurTag' => $objet->getEmail(),
            'emailAValiderUtilisateurTag' => $objet->getEmail(),
            'nonceUtilisateurTag' => $objet->getNonce(),
        ];
    }
    ////////////////////////////////////
}