<?php
namespace App\Jicursum\Controleur;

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
            var_dump($choix);
            $i++;
            $poursuiteEtudes = $choix[0];
            $avis = $choix[1];
            AdministrateurRepository::modifierAvisPoursuiteEtudes($poursuiteEtudes,$loginEtudiant,$avis);
        }

        MessageFlash::ajouter("success", "Avis modifiés");
        ControleurUtilisateur::redirectionVersActionURL("afficherNotes&loginEtudiant=$loginEtudiant","utilisateur");
    }

    public static function ajouterAgregation():void
    {
        if (!isset($_REQUEST['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        AdministrateurRepository::creerAgregation($_REQUEST['numAgregation'],$_REQUEST['nomAgregation']??null, $auteur);
    }

    public static function supprimerAgregation():void
    {
        if (!isset($_REQUEST['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AdministrateurRepository::supprimerAgregation($_REQUEST['numAgregation']);
        MessageFlash::ajouter("success", "Agrégation supprimée");
        self::redirectionVersActionURL("afficherListeAgregation","administrateur");
    }

    public static function ajouterRegroupementAgregation():void
    {
        if (!isset($_REQUEST['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        if (!isset($_REQUEST['numRegroupement'])){
            MessageFlash::ajouter("warning", "Pas de numéro de regroupement transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        if (!isset($_REQUEST['coefficient'])){
            MessageFlash::ajouter("warning", "Pas de numéro de coefficient transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AdministrateurRepository::ajouterRegroupementAgregation($_REQUEST['numAgregation'], $_REQUEST['numRegroupement'], $_REQUEST['coefficient']);
    }

    public static function supprimerRegroupementAgregation():void
    {
        if (!isset($_REQUEST['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        if (!isset($_REQUEST['numRegroupement'])){
            MessageFlash::ajouter("warning", "Pas de numéro de regroupement transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AdministrateurRepository::supprimerRegroupementAgregation($_REQUEST['numAgregation'], $_REQUEST['numRegroupement']);
    }

    public static function getAgregationsAccessible(): array
    {
        return AdministrateurRepository::getAgregationsAccessible(ConnexionUtilisateur::getLoginUtilisateurConnecte());
    }

    public static function afficherListeAgregation():void{
        $agregations = self::getAgregationsAccessible();
        self::afficherVueGenerale([
            "agregations" => $agregations,
            "titre" => "Liste d'agrégations",
            "cheminCorpsVue" => "utilisateur/listeAgregations.php"
        ]);
    }

    public static function afficherContenuAgregation():void{
        if (!isset($_REQUEST['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $numAgregation = $_REQUEST['numAgregation'];
        $agregation = AdministrateurRepository::recupererAgregation($numAgregation);
        $regroupements = AdministrateurRepository::recuperRegroupementsAgregation($numAgregation);
        $regroupementsPossibleAjouter = AdministrateurRepository::recupererRegroupementPossibleAjouter($numAgregation);
        //soit $regroupementsPossibleAjouter un tableau contenant des couples 'numeroRegroupement' et 'nomRessource'
        self::afficherVueGenerale([
            "agregation" => $agregation,
            "regroupements" => $regroupements,
            "regroupementsPossibleAjouter" => $regroupementsPossibleAjouter,
            "titre" => $agregation->getNumero(),
            "cheminCorpsVue" => "utilisateur/detailAgregation.php"
        ]);
    }
}
