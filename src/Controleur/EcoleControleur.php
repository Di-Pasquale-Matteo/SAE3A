<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\UtilisateurDataObject\Ecole;
use App\Jicursum\Modele\UtilisateurRepository\EcoleRepository;

class ControleurEcole{

    public static function creerDemandeDepuisFormulaire(): void
    {
        $nouvelleDemande = new Ecole($_GET['login'], $_GET['nom']);
        EcoleRepository::creerDemande($nouvelleDemande);
    }


}