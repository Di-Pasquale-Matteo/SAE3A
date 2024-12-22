<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use App\Jicursum\Service\PdfGenerator;
use App\Jicursum\Service\PdfGeneratorService;

class ControleurEtudiant extends ControleurUtilisateur
{
    private Etudiant $etudiant;

    public static function afficherDemandesAcces() : void {
        if (!isset($_REQUEST['loginEtudiant'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherNotes","etudiant");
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
        if (!isset($_REQUEST['loginEtudiant']) or !isset($_REQUEST['loginEcole'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        $etudiantLogin = $_REQUEST['loginEtudiant'];
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_REQUEST['loginEcole'];
        /** @var Ecole $ecole */
        $ecole = (new EcoleRepository())->recupererParClePrimaire($loginEcole);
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
        if (!isset($_REQUEST['loginEtudiant']) or !isset($_REQUEST['loginEcole'])) {
            MessageFlash::ajouter("warning", "Erreur de login");
            ControleurEtudiant::redirectionVersActionURL("afficherDemandesAcces","etudiant");
        }
        $etudiantLogin = $_REQUEST['loginEtudiant'];
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_REQUEST['loginEcole'];
        $ecole = (new EcoleRepository())->recupererParClePrimaire($loginEcole);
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
            "Profil" => "afficherNotes&loginEtudiant=" . ConnexionUtilisateur::getLoginUtilisateurConnecte(),
            "Demandes d'acces au profil" => "afficherDemandesAcces&loginEtudiant=".ConnexionUtilisateur::getLoginUtilisateurConnecte(),
        );

        return $boutons_nav;
    }

    public static function getNomPrenomEtudiantConnecte(): string
    {
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        return $etudiant->getPrenomEtudiant() . " " . ucwords($etudiant->getNomEtudiant());
    }

    public static function afficherVueParDefaut(): void
    {
        self::afficherNotes();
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
        ConnexionUtilisateur::connecter($login,"etudiant");
        MessageFlash::ajouter("success","email valider avec succes");
        self::redirectionVersActionURL("afficherNotes","etudiant");
    }

    public static function genererPdf(): void {
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginUtilisateur);
        $data = EtudiantRepository::recupererInfosPdf($etudiant);
        $data['cheminImage'] = realpath(__DIR__ . '/../../ressources/images/UM_et_IUT.png');

        PdfGenerator::genererPdf($data);
    }
}
