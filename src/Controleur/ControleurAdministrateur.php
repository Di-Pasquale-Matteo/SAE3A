<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\AdministrateurRepository;

class ControleurAdministrateur extends ControleurUtilisateur
{

    public static function afficherImporterNotes(String $message = "") : void
    {
        self::afficherVueGenerale([
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php",
            "message" => $message
        ]);
    }


    public static function importerFichierNotes(): void
    {
        $filePath = AdministrateurRepository::importerFichierNotes();
        if ($filePath == null) return;

        $donneesAInserer = AdministrateurRepository::traiterExcel($filePath);

        AdministrateurRepository::insererDansBaseDeDonnees($donneesAInserer);
    }

    public static function afficherVueGenerale(array $parametres = [], $controleur = 'utilisateur'): void
    {
        parent::afficherVueGenerale($parametres, self::getNomControleur());
    }

    public static function afficherErreur(string $messageErreur = "", $controleur = 'utilisateur'): void
    {
        parent::afficherErreur($messageErreur, self::getNomControleur());
    }

    public static function afficherDemandesCreations(): void
    {
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVueGenerale(["ecoles" => $ecoles, "titre" => "Liste des demandes", "cheminCorpsVue" => "administrateur/demandesCreation.php"]);
    }

    public static function afficherGestionDemandeCreation(): void
    {
        if (!isset($_GET['login'])) {
            self::afficherVueGenerale(["titre" => "Erreur de login", "cheminCorpsVue" => "erreurGenerale.php"]);
        } else {
            $login = $_GET['login'];
            $compteAttente = EcoleRepository::recupererDemandesEcoleParLogin($login);
            if ($compteAttente != NULL) {
                self::afficherVueGenerale(["compteAttente" => $compteAttente, "titre" => "Gestion des demandes de création", "cheminCorpsVue" => "administrateur/gestionDemandeCreation.php"]);
            } else {
                self::afficherErreur("Pas de demande de création de compte avec le login : " . htmlspecialchars($login));
            }
        }
    }

    public static function accepterDemande(): void
    {
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($_GET['login']);
        EcoleRepository::accepterDemande($ecole);
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVueGenerale(["ecoles" => $ecoles, "compteAttente" => $ecole, "titre" => "Liste des demandes", "cheminCorpsVue" => "administrateur/demandeCreationAcceptee.php"]);
    }

    public static function refuserDemande(): void
    {
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($_GET['login']);
        EcoleRepository::refuserDemande($ecole);
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVueGenerale(["ecoles" => $ecoles, "compteAttente" => $ecole, "titre" => "Liste des demandes", "cheminCorpsVue" => "administrateur/demandeCreationRefusee.php"]);
    }

    protected static function getNomControleur(): string
    {
        return 'administrateur';
    }

    protected static function getBoutonsNav(): array
    {
        $boutons_nav = array(
            "Liste des étudiants" => "afficherListe",
            "Importer des notes" => "importerFichierNotes",
            "Demandes de création de compte" => "afficherDemandesCreations"
        );

        return $boutons_nav;
    }
}
