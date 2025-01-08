<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Exceptions\AlreadyTakenException;
use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Exceptions\IncorrectInformationException;
use App\Jicursum\Exceptions\MailException;
use App\Jicursum\Exceptions\MissingInformationException;
use App\Jicursum\Exceptions\NotConnectedException;
use App\Jicursum\Exceptions\UnallowedException;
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

    /**
     * @throws UnallowedException
     */
    private static function estPasEcole(): void {
        if (ConnexionUtilisateur::getTypeUtilisateurConnecte() != "ecole"){
            throw new UnallowedException("Vous n'êtes pas une école");
        }
    }

    public static function afficherVueParDefaut(): void
    {
        try {
            self::personneConnecte();
            self::estPasEcole();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }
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
        try {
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
            MessageFlash::ajouter("success", "La demande de création de compte à bien été envoyée aux Administrateurs");
        } catch (AlreadyTakenException|DatabaseException|MissingInformationException|MailException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            ControleurEcole::redirectionVersActionURL('afficherFormulaireCreationCompte', 'utilisateur');
        }

        self::redirectionVersActionURL('afficherVueParDefaut', 'utilisateur');
    }

    #[NoReturn]
    public static function demanderAccesProfil(): void
    {
        try {
            self::personneConnecte();
            self::estPasEcole();
            /** @var Etudiant $etudiant */
            $etudiant = (new EtudiantRepository())->recupererParClePrimaire($_REQUEST['loginEtudiant']);
            /** @var Ecole $ecole */
            if ($_REQUEST['loginEcole'] != ConnexionUtilisateur::getLoginUtilisateurConnecte()){
                throw new IncorrectInformationException("Le login n'est pas le même que celui de l'utilisateur connecté");
            }
            $ecole = (new EcoleRepository())->recupererParClePrimaire($_REQUEST['loginEcole']);
            EcoleRepository::demanderAccesProfil($etudiant, $ecole);
            try {
                Email::envoiEmailDemandeAccesCompte($etudiant, $ecole);
            }
            catch (MailException $e){
                MessageFlash::ajouter("warning", $e->getMessage());
            }
            catch (MissingInformationException){
                MessageFlash::ajouter("info", "L'étudiant n'a pas d'email validé, il ne sera pas notifié par mail");
            }
            MessageFlash::ajouter("success", "Demande envoyée avec succés");

        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (DatabaseException|IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }
        self::redirectionVersActionURL("afficherListe", "ecole");
    }

    public static function preparerAutorisationsAccesCompteEtudiants(): void
    {
        try {
            self::personneConnecte();
            self::estPasEcole();
            $tableauLoginEtudiant = (new EcoleRepository())->recupererLoginsEtudiantAccessible(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (IdNotFoundException|NotConnectedException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        }
        ConnexionUtilisateur::setAutorisationsAccesCompteEtudiants($tableauLoginEtudiant);
    }

    public static function possedeAutorisationAccesCompteEtudiant(string $loginEtudiant): bool
    {
        try {
            self::personneConnecte();
            self::estPasEcole();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        if (!ConnexionUtilisateur::isSetAutorisationsAccesCompteEtudiants()) {
            self::preparerAutorisationsAccesCompteEtudiants();
        }
        return ConnexionUtilisateur::possedeAutorisation($loginEtudiant);
    }

}