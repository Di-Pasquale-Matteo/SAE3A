<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\AdministrateurRepository;

class ControleurAdministrateur extends ControleurUtilisateur
{

    public static function afficherImporterNotes() : void
    {
        self::afficherVueGenerale([
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php"
        ]);
    }

    public static function importerFichierNotes(): void
    {
        file_put_contents(__DIR__ . '/../../temp/progress.txt', json_encode(['total' => 1, 'current' => 0]));
        $filePath = AdministrateurRepository::importerFichierNotes();

        $donneesAInserer = AdministrateurRepository::traiterExcel($filePath);
        unlink($filePath); //Supprimer le fichier

        AdministrateurRepository::insererDansBaseDeDonnees($donneesAInserer);
    }

    public static function afficherDemandesCreations() : void {
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVueGenerale([
            "ecoles" => $ecoles,
            "titre" => "Liste des demandes",
            "cheminCorpsVue" => "administrateur/demandesCreation.php"
        ]);
    }

    public static function accepterDemande(): void
    {
        if (!isset($_REQUEST['login'])){
            MessageFlash::ajouter('warning','Erreur de login');
            self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
        }
        $login = $_REQUEST['login'];
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($login);
        EcoleRepository::accepterDemande($ecole);
        Email::envoyerEmailDemandeCreationCompteAccepter($ecole);
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($login)." a bien été acceptée !");
        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
    }

    public static function refuserDemande(): void
    {
        if (!isset($_REQUEST['login'])){
            MessageFlash::ajouter('warning','Erreur de login');
            self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
        }
        $login = $_REQUEST['login'];
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($_REQUEST['login']);
        EcoleRepository::refuserDemande($ecole);
        Email::envoyerEmailDemandeCreationCompteRefuser($ecole);
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($login)." a bien été refusée !");
        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
    }

    public static function afficherVueParDefaut(){
        self::afficherListe();
    }

    public static function getNomControleur(): string
    {
        return 'administrateur';
    }

    public static function getBoutonsNav(): array
    {
        $boutons_nav = array(
            "Liste des étudiants" => "afficherListe",
            "Importer des notes" => "afficherImporterNotes",
            "Demandes de création de compte" => "afficherDemandesCreations",
            "Liste des agrégations" => "afficherListeAgregation"
        );

        return $boutons_nav;
    }

    public static function modifierAvisPoursuiteEtudes(): void
    {
        if (!isset($_REQUEST['loginEtudiant'])){
            MessageFlash::ajouter("warning", "Pas de login étudiant transmis");
            self::redirectionVersActionURL("afficherListe","utilisateur");
        }

        $loginEtudiant = $_REQUEST['loginEtudiant'];
        $i=1;
        while(isset($_REQUEST["choix$i"])){
            $choix = explode(":",$_REQUEST["choix$i"]);
            echo "\n";
            $i++;
            $poursuiteEtudes = $choix[0];
            $avis = $choix[1];
            echo $poursuiteEtudes;
            AdministrateurRepository::modifierAvisPoursuiteEtudes($poursuiteEtudes,$loginEtudiant,$avis);
        }

        MessageFlash::ajouter("success", "Avis modifiés");
        ControleurUtilisateur::redirectionVersActionURL("afficherNotes&loginEtudiant=$loginEtudiant","utilisateur");
    }

}
