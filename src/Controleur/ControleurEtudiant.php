<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Service\PdfGenerator;
use App\Jicursum\Service\PdfGeneratorService;
use JetBrains\PhpStorm\NoReturn;

class ControleurEtudiant extends ControleurUtilisateur
{

    private static function estPasEtudiant(): bool {
        $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
        if ($type != "etudiant"){
            MessageFlash::ajouter('warning', "Vous n'êtes pas étudiant");
            self::redirectionVersActionURL("afficherVueParDefaut",$type);
            return true;
        }
        return false;
    }

    public static function afficherVueParDefaut(): void
    {
        self::personneConnecte();
        self::estPasEtudiant();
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
            "Demandes d'acces au profil" => "afficherDemandesAcces&loginEtudiant=".ConnexionUtilisateur::getLoginUtilisateurConnecte(),
        ];
    }

    public static function afficherDemandesAcces() : void {
        self::personneConnecte();
        self::estPasEtudiant();
        if (!isset($_REQUEST['loginEtudiant'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","etudiant");
        }
        if ($_REQUEST['loginEtudiant'] != ConnexionUtilisateur::getLoginUtilisateurConnecte()){
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes", "etudiant");
        }
        if ((new EtudiantRepository())->recupererParClePrimaire($_REQUEST['loginEtudiant']) == null) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","etudiant");
        }
        $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($_REQUEST['loginEtudiant']);
        self::afficherVueGenerale([
            "loginEtudiant" => $_REQUEST['loginEtudiant'],
            "ecoles" => $ecoles,
            "titre" => "Liste des demandes d'accès",
            "cheminCorpsVue" => "etudiant/demandesAcces.php"
        ]);
    }

    public static function accepterDemandeAcces() : void
    {
        self::personneConnecte();
        self::estPasEtudiant();
        self::gererDemandesAcces(true);
    }

    public static function refuserDemandeAcces() : void
    {
        self::personneConnecte();
        self::estPasEtudiant();
        self::gererDemandesAcces(false);
    }

    private static function gererDemandesAcces(bool $estAcceptee): void
    {
        self::personneConnecte();
        self::estPasEtudiant();
        if (!isset($_REQUEST['loginEtudiant']) or !isset($_REQUEST['loginEcole'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces", "etudiant");
        }
        if ($_REQUEST['loginEtudiant'] != ConnexionUtilisateur::getLoginUtilisateurConnecte()){
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces", "etudiant");
        }
        $etudiantLogin = $_REQUEST['loginEtudiant'];
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_REQUEST['loginEcole'];
        /** @var Ecole $ecole */
        $ecole = (new EcoleRepository())->recupererParClePrimaire($loginEcole);
        if ($etudiant == NULL || $ecole == NULL) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces", "etudiant");
        }

        if ($estAcceptee) {
            if (!EtudiantRepository::accepterDemandeAccesProfil($etudiant, $ecole)) {
                MessageFlash::ajouter("info", "Pas de demande de cette école");
            } else {
                MessageFlash::ajouter("success", "La demande de l'école " . htmlspecialchars($loginEcole) . " a bien été acceptée !");

            }
        } else {
            if (!EtudiantRepository::refuserDemandeAccesProfil($etudiant, $ecole)) {
                MessageFlash::ajouter("info", "Pas de demande de cette école");
            } else {
                MessageFlash::ajouter("success", "La demande de l'école " . htmlspecialchars($loginEcole) . " a bien été refusée !");
            }
        }
        self::afficherDemandesAcces(); //Retourne à la page d'avant
    }

    public static function getNomPrenomEtudiantConnecte(): string
    {
        self::personneConnecte();
        self::estPasEtudiant();
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        return $etudiant->getPrenomEtudiant() . " " . ucwords($etudiant->getNomEtudiant());
    }

    #[NoReturn]
    public static function validerEmail(): void{
        if (!isset($_REQUEST["login"]) || !isset($_REQUEST["nonce"])){
            MessageFlash::ajouter("warning", "Erreur dans la validation de l'email");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","utilisateur");
        }
        $login = $_REQUEST["login"];
        if (!Email::traiterEmailValidation($login,$_REQUEST["nonce"])){
            MessageFlash::ajouter("warning", "Erreur dans le traitement de l'email de validation");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","utilisateur");
        }
        ConnexionUtilisateur::connecter($login,"etudiant");
        MessageFlash::ajouter("success","email valider avec succes");
        self::redirectionVersActionURL("afficherNotes","etudiant");
    }

    public static function genererPdf(): void {
        self::personneConnecte();
        self::estPasEtudiant();
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        $data = EtudiantRepository::recupererInfosPdf($etudiant);
        $data['cheminImage'] = realpath(__DIR__ . '/../../ressources/images/UM_et_IUT.png');

        PdfGenerator::genererPdf($data);
    }
}
