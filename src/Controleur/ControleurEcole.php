<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\Repository\EcoleRepository;

class ControleurEcole extends ControleurUtilisateur {

    public static function creerDemandeDepuisFormulaire(): void
    {
        $nouvelleDemande = new Ecole($_GET['login'], $_GET['mdp']);
        EcoleRepository::creerDemande($nouvelleDemande);
        ControleurUtilisateur::authentification();
    }

    public static function demanderAccesProfil(): void{
        EcoleRepository::demanderAccesProfil($_GET['loginEtudiant'], $_GET['loginEcole']);
        self::afficherListe(self::getNomControleur());
    }


    protected static function getNomControleur(): string
    {
        return 'ecole';
    }

    protected static function getBoutonsNav(): array
    {
        $boutons_nav = array(
            "Liste des étudiants" => "afficherListe"
        );

        return $boutons_nav;
    }
}