<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;

class ControleurEtudiant extends ControleurUtilisateurAvecEmail
{
    private Etudiant $etudiant;

    public static function afficherDemandesAcces() : void {
        if (!isset($_GET['etudiantLogin'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","etudiant");
        }
        if ((new EtudiantRepository())->recupererParClePrimaire($_GET['etudiantLogin']) == null) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","etudiant");
        }
            $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($_GET['etudiantLogin']);
            self::afficherVueGenerale([
                "etudiantLogin" => $_GET['etudiantLogin'],
                "ecoles" => $ecoles,
                "titre" => "Liste des demandes d'accès",
                "cheminCorpsVue" => "etudiant/demandesAcces.php"
            ]);
    }

    public static function accepterDemandeAcces() : void
    {
        if (!isset($_GET['etudiantLogin']) or !isset($_GET['loginEcole'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        $etudiantLogin = $_GET['etudiantLogin'];
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_GET['loginEcole'];
        $ecole = (new EcoleRepository())->recupererEcoleParLogin($loginEcole);
        if ($etudiant == NULL || $ecole == NULL) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        if (!EtudiantRepository::accepterDemandeAccesProfil($etudiant, $ecole)){
            MessageFlash::ajouter("info", "Pas de demande de cette école");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($loginEcole)." a bien été acceptée !");
        self::afficherDemandesAcces();
    }

    public static function refuserDemandeAcces() : void
    {
        if (!isset($_GET['etudiantLogin']) or !isset($_GET['loginEcole'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        $etudiantLogin = $_GET['etudiantLogin'];
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_GET['loginEcole'];
        $ecole = (new EcoleRepository())->recupererEcoleParLogin($loginEcole);
        if ($etudiant == NULL || $ecole == NULL) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        if (!EtudiantRepository::refuserDemandeAccesProfil($etudiant, $ecole)){
            MessageFlash::ajouter("info", "Pas de demande de cette école");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($loginEcole)." a bien été refusée !");
        self::afficherDemandesAcces();
    }

    public static function getNomControleur(): string
    {
        return 'etudiant';
    }

    protected static function getBoutonsNav(): array
    {
        $boutons_nav = array(
            "Profil" => "afficherNotes&etudiantLogin=" . ConnexionUtilisateur::getLoginUtilisateurConnecte(),
            "Demandes d'acces au profil" => "afficherDemandesAcces&etudiantLogin=".ConnexionUtilisateur::getLoginUtilisateurConnecte(),
        );

        return $boutons_nav;
    }

    public static function getNomPrenomEtudiantConnecte(): string
    {
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        return $etudiant->getPrenomEtudiant() . " " . ucwords($etudiant->getNomEtudiant());
    }

    public static function afficherVueParDefaut()
    {
        self::afficherNotes(ConnexionUtilisateur::getLoginUtilisateurConnecte());
    }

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
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($login);
        self::afficherNotes($etudiant);
    }

    public static function afficherVueParDefaut(){
        self::afficherNotes(ConnexionUtilisateur::getLoginUtilisateurConnecte());
    }

}
