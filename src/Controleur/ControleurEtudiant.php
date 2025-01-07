<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Exceptions\IncorrectInformationException;
use App\Jicursum\Exceptions\MissingInformationException;
use App\Jicursum\Exceptions\NotConnectedException;
use App\Jicursum\Exceptions\UnallowedException;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Service\PdfGenerator;
use JetBrains\PhpStorm\NoReturn;

class ControleurEtudiant extends ControleurUtilisateur
{

    /**
     * @throws UnallowedException
     */
    private static function estPasEtudiant(): void {
        if (ConnexionUtilisateur::getTypeUtilisateurConnecte() != "etudiant"){
            throw new UnallowedException("Vous n'êtes pas un étudiant");
        }
    }

    public static function afficherVueParDefaut(): void
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        self::afficherNotes();
    }

    public static function getNomControleur(): string
    {
        return 'etudiant';
    }

    public static function getBoutonsNav(): array
    {
        return [
            "Profil" => "afficherNotes&loginEtudiant=" . ConnexionUtilisateur::getLoginUtilisateurConnecte(),
            "Demandes d'acces au profil" => "afficherDemandesAcces&loginEtudiant=" . ConnexionUtilisateur::getLoginUtilisateurConnecte(),
        ];
    }

    public static function afficherDemandesAcces(): void
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
            if (!isset($_REQUEST['loginEtudiant']))
                throw new MissingInformationException("Login de l'étudiant est manquant");
            if ($_REQUEST['loginEtudiant'] != ConnexionUtilisateur::getLoginUtilisateurConnecte()){
                throw new IncorrectInformationException("Le login n'est pas le même que celui de l'utilisateur connecté");
            }
            if ((new EtudiantRepository())->recupererParClePrimaire($_REQUEST['loginEtudiant']) == null)
                throw new IdNotFoundException("L'étudiant n'as pas été trouvé");

            $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($_REQUEST['loginEtudiant']);
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException|IdNotFoundException|IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            ControleurEtudiant::redirectionVersActionURL("afficherNotes", "etudiant");
        }

        self::afficherVueGenerale([
            "loginEtudiant" => $_REQUEST['loginEtudiant'],
            "ecoles" => $ecoles,
            "titre" => "Liste des demandes d'accès",
            "cheminCorpsVue" => "etudiant/demandesAcces.php"
        ]);
    }

    public static function accepterDemandeAcces(): void
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        self::gererDemandesAcces(true);
    }

    public static function refuserDemandeAcces(): void
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        self::gererDemandesAcces(false);
    }

    private static function gererDemandesAcces(bool $estAcceptee): void
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
            if (!isset($_REQUEST['loginEtudiant']) or !isset($_REQUEST['loginEcole']))
                throw new MissingInformationException("Login étudiant et/ou école manquant");

            $etudiantLogin = $_REQUEST['loginEtudiant'];
            $loginEcole = $_REQUEST['loginEcole'];

            if ($etudiantLogin != ConnexionUtilisateur::getLoginUtilisateurConnecte()){
                throw new IncorrectInformationException("Le login n'est pas le même que celui de l'utilisateur connecté");
            }

            $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);
            $ecole = (new EcoleRepository())->recupererParClePrimaire($loginEcole);

            if ($etudiant == NULL)
                throw new IdNotFoundException("L'étudiant n'a pas été trouvé dans la BDD.");
            if ($ecole == NULL)
                throw new IdNotFoundException("L'école n'as pas été trouvée dans la BDD.");

            /** @var Etudiant $etudiant */
            /** @var Ecole $ecole */
            if ($estAcceptee)
                EtudiantRepository::accepterDemandeAccesProfil($etudiant, $ecole);
            else
                EtudiantRepository::refuserDemandeAccesProfil($etudiant, $ecole);
            $resultat = $estAcceptee ? 'acceptée' : 'refusée';
            MessageFlash::ajouter("success", "La demande de l'école " . htmlspecialchars($loginEcole) . " a bien été $resultat !");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (DatabaseException|MissingInformationException|IdNotFoundException|IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }

        self::redirectionVersActionURL("afficherDemandesAcces", "etudiant");
    }

    public static function getNomPrenomEtudiantConnecte(): string
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        return $etudiant->getPrenomEtudiant() . " " . ucwords($etudiant->getNomEtudiant());
    }

    #[NoReturn]
    public static function validerEmail(): void
    {
        try {
            if (!isset($_REQUEST["login"]) || !isset($_REQUEST["nonce"]))
                throw new MissingInformationException("Informations manquantes dans le lien de validation d'Email.");

            $login = $_REQUEST["login"];
            Email::traiterEmailValidation($login, $_REQUEST["nonce"]);
            ConnexionUtilisateur::connecter($login, "etudiant");
            MessageFlash::ajouter("success", "email valider avec succes");
            self::redirectionVersActionURL("afficherNotes", "etudiant");
        } catch (MissingInformationException
                |DatabaseException
                |IdNotFoundException
                |IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherNotes", "utilisateur");
        }
    }

    public static function genererPdf(): void
    {
        try {
            self::personneConnecte();
            self::estPasEtudiant();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        $data = EtudiantRepository::recupererInfosPdf($etudiant);
        $data['cheminImage'] = realpath(__DIR__ . '/../../ressources/images/UM_et_IUT.png');

        PdfGenerator::genererPdf($data);
    }
}
