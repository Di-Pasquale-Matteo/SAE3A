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
        return array_merge(["nomProfesseur", "prenomProfesseur",], parent::getNomsColonnesRead());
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
        return ['loginProfesseur', 'nomProfesseur', 'prenomProfesseur'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Professeur $objet */
        return [
            'loginProfesseurTag' => $objet->getLogin(),
            'nomProfesseurTag' => $objet->getNomProfesseur(),
            'prenomProfesseurTag' => $objet->getPrenomProfesseur(),
        ];
    }
    ////////////////////////////////////
}