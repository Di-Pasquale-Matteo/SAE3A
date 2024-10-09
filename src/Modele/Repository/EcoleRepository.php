<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\DataObject\Ecole;


class EcoleRepository extends UtilisateurRepository{
    protected function getNomTable(): string
    {
        return "Ecoles";
    }
    protected function getNomClePrimaire(): string
    {
        return "loginEcole";
    }
    protected function getNomsColonnes(): array
    {
        return ["loginEcole", "mdpEcole"];
    }
    protected function formatTableauSQL(Utilisateur $objet): array
    {
        /** @var Ecole $objet */
        return array(
            "loginTag"=>$objet->getLogin(),
            "mdpTag"=>$objet->getMdp(),
        );
    }
    protected function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur
    {
        $ecole = new Ecole($objetFormatTableau['loginEcole'],$objetFormatTableau['mdpEcole']);
        return $ecole;
    }
}
