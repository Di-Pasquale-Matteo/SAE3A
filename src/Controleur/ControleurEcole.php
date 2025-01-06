<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\MotDePasse;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\CompteEnAttente;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\CompteEnAttenteRepository;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use JetBrains\PhpStorm\NoReturn;

class ControleurEcole extends ControleurUtilisateur{
    public static function afficherVueParDefaut(): void
    {
        self::afficherListe();
    }

    public static function getNomControleur(): string
    {
        return 'ecole';
    }

    public static function getBoutonsNav(): array
    {
        return [
            "Liste des étudiants" => "afficherListe",
            "Liste des agrégations" => "afficherListeAgregation"
        ];
    }

    public static function creerDemandeDepuisFormulaire(): void
    {
        $nouvelleDemande = new CompteEnAttente(
            $_REQUEST['login'],
            MotDePasse::hacher($_REQUEST['mdp']),
            "",
            $_REQUEST['email'],
            MotDePasse::genererChaineAleatoire(),
            $_REQUEST['nom'],
            $_REQUEST['prenom'],
            $_REQUEST['formation'],
            $_REQUEST['etablissement'],
        );
        CompteEnAttenteRepository::creerDemande($nouvelleDemande);
        Email::envoiEmailValidation($nouvelleDemande);
        MessageFlash::ajouter("success","La demande de création de compte à bien été envoyée aux Administrateurs");
        ControleurUtilisateur::afficherVueParDefaut();
    }

    #[NoReturn]
    public static function demanderAccesProfil(): void{
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($_REQUEST['loginEtudiant']);
        /** @var Ecole $ecole */
        $ecole = (new EcoleRepository())->recupererParClePrimaire($_REQUEST['loginEcole']);
        EcoleRepository::demanderAccesProfil($etudiant, $ecole);
        self::redirectionVersActionURL("afficherListe","ecole");
    }

    public static function preparerAutorisationsAccesCompteEtudiants(): void {
        $tableauLoginEtudiant = (new EcoleRepository())->recupererLoginsEtudiantAccessible(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        ConnexionUtilisateur::setAutorisationsAccesCompteEtudiants($tableauLoginEtudiant);
    }

    public static function possedeAutorisationAccesCompteEtudiant(String $loginEtudiant): bool{
        if (!ConnexionUtilisateur::isSetAutorisationsAccesCompteEtudiants()){
            self::preparerAutorisationsAccesCompteEtudiants();
        }
        return ConnexionUtilisateur::possedeAutorisation($loginEtudiant);
    }

}