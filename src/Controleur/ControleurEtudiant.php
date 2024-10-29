<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;

class ControleurEtudiant extends ControleurUtilisateur
{
    private Etudiant $etudiant;

    public static function afficherDemandesAcces(String $message = "") : void {
        if (!isset($_GET['etudiantLogin']))
            self::afficherErreur('Pas de login d\'étudiant fournis');
        else {
            if ((new EtudiantRepository())->recupererParClePrimaire($_GET['etudiantLogin']) != null) {
                $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($_GET['etudiantLogin']);
                self::afficherVueGenerale([
                    "etudiantLogin" => $_GET['etudiantLogin'],
                    "ecoles" => $ecoles,
                    "titre" => "Liste des demandes d'accès",
                    "cheminCorpsVue" => "etudiant/demandesAcces.php",
                    "message" => $message
                ]);
            } else
                self::afficherErreur("Pas d'étudiant de ce login");
        }
    }

    public static function accepterDemandeAcces() : void
    {
        if (!isset($_GET['etudiantLogin']) or !isset($_GET['loginEcole'])) {
            self::afficherErreur('Pas de login d\'étudiant ou/et d\'école fournis');
            return;
        }
        $etudiantLogin = $_GET['etudiantLogin'];
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_GET['loginEcole'];
        $ecole = (new EcoleRepository())->recupererEcoleParLogin($loginEcole);
        if ($etudiant == NULL || $ecole == NULL) {
            self::afficherErreur("Erreur de login");
            return;
        }
        if (!EtudiantRepository::accepterDemandeAccesProfil($etudiant, $ecole)){
            self::afficherErreur("Pas de demande de cette école");
            return;
        }
        self::afficherDemandesAcces("La demande de l'école ".htmlspecialchars($loginEcole)." a bien été acceptée !");
    }

    public static function refuserDemandeAcces() : void
    {
        if (!isset($_GET['etudiantLogin']) or !isset($_GET['loginEcole'])) {
            self::afficherErreur('Pas de login d\'étudiant ou/et d\'école fournis');
            return;
        }
        $etudiantLogin = $_GET['etudiantLogin'];
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($etudiantLogin);

        $loginEcole = $_GET['loginEcole'];
        $ecole = (new EcoleRepository())->recupererEcoleParLogin($loginEcole);
        if ($etudiant == NULL || $ecole == NULL) {
            self::afficherErreur("Erreur de login");
            return;
        }
        if (!EtudiantRepository::refuserDemandeAccesProfil($etudiant, $ecole)){
            self::afficherErreur("Pas de demande de cette école");
            return;
        }
        self::afficherDemandesAcces("La demande de l'école ".htmlspecialchars($loginEcole)." a bien été refusée !");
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

    public static function validerEmail(): void{
        if (!isset($_REQUEST["login"]) || !isset($_REQUEST["nonce"])){
            self::afficherErreur("Données incomplète");
            return;
        }
        $login = $_REQUEST["login"];
        if (!Email::traiterEmailValidation($login,$_REQUEST["nonce"])){
            self::afficherErreur("erreur dans le traitement du mail");
            return;
        }
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($login);
        self::afficherNotes($etudiant);
    }
}
