<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\UtilisateurDataObject\Ecole;
use App\Jicursum\Modele\UtilisateurRepository\EcoleRepository;

class ControleurEcole{

    public static function creerDemandeDepuisFormulaire(): void
    {
        $nouvelleDemande = new Ecole($_POST['login'], $_POST['mdp']);
        EcoleRepository::creerDemande($nouvelleDemande);
    }


}