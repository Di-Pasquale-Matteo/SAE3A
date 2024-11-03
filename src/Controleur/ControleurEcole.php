<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MotDePasse;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

class ControleurEcole extends ControleurUtilisateurAvecEmail {

    public static function creerDemandeDepuisFormulaire(): void
    {
        $nouvelleDemande = new Ecole($_GET['login'],
            MotDePasse::hacher($_GET['mdp']),
            "",
            $_GET['email'],
            MotDePasse::genererChaineAleatoire()
        );
        Email::envoiEmailValidation($nouvelleDemande);
        EcoleRepository::creerDemande($nouvelleDemande);
        ControleurUtilisateur::authentification();
    }

    public static function demanderAccesProfil(): void{
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($_GET['loginEtudiant']);
        /** @var Ecole $ecole */
        $ecole = (new EcoleRepository())->recupererParClePrimaire($_GET['loginEcole']);
        EcoleRepository::demanderAccesProfil($etudiant, $ecole);
        self::afficherListe();
    }


    public static function getNomControleur(): string
    {
        return 'ecole';
    }

    public static function getBoutonsNav(): array
    {
        $boutons_nav = array(
            "Liste des étudiants" => "afficherListe"
        );

        return $boutons_nav;
    }
}