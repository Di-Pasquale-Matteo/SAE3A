<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\MessageFlash;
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
        file_put_contents('/var/www/html/sae3a-base/temp/progress.txt', json_encode(['total' => 1, 'current' => 0]));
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
        if (!isset($_GET['login'])){
            MessageFlash::ajouter('warning','Erreur de login');
            self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
        }
        $login = $_GET['login'];
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($login);
        EcoleRepository::accepterDemande($ecole);
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($login)." a bien été acceptée !");
        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
    }

    public static function refuserDemande(): void
    {
        if (!isset($_GET['login'])){
            MessageFlash::ajouter('warning','Erreur de login');
            self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
        }
        $login = $_GET['login'];
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($_GET['login']);
        EcoleRepository::refuserDemande($ecole);
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($login)." a bien été refusée !");
        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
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
            "Demandes de création de compte" => "afficherDemandesCreations"
        );

        return $boutons_nav;
    }
}
