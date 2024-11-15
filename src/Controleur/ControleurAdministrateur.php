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
            "Liste des agrégations" => "afficherListeAggregation"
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
            // Si selected, ça veut dire que c'est la valeur déjà existante donc pas besoin de l'insérer
            if($choix[2] == "selected") continue;
            $poursuiteEtudes = $choix[0];
            $avis = $choix[1];
            echo $poursuiteEtudes;
            AdministrateurRepository::modifierAvisPoursuiteEtudes($poursuiteEtudes,$loginEtudiant,$avis);
        }

        MessageFlash::ajouter("success", "Avis modifiés");
        ControleurUtilisateur::redirectionVersActionURL("afficherNotes&loginEtudiant=$loginEtudiant","utilisateur");
    }

    public static function ajouterAggregation():void
    {
        if (!isset($_REQUEST['numAggregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'aggrégation transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        AdministrateurRepository::creerAggregation($_REQUEST['numAggregation'],$_REQUEST['nomAggregation']??null, $auteur);
    }

    public static function supprimerAggregation():void
    {
        if (!isset($_REQUEST['numAggregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'aggrégation transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        AdministrateurRepository::supprimerAggregation($_REQUEST['numAggregation']);
        MessageFlash::ajouter("success", "Agrégation supprimée");
        self::redirectionVersActionURL("afficherListeAggregation","administrateur");
    }

    public static function ajouterRegroupementAggregation():void
    {
        if (!isset($_REQUEST['numAggregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'aggrégation transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        if (!isset($_REQUEST['numRegroupement'])){
            MessageFlash::ajouter("warning", "Pas de numéro de regroupement transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        if (!isset($_REQUEST['coefficient'])){
            MessageFlash::ajouter("warning", "Pas de numéro de coefficient transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        AdministrateurRepository::ajouterRegroupementAggregation($_REQUEST['numAggregation'], $_REQUEST['numRegroupement'], $_REQUEST['coefficient']);
    }

    public static function supprimerRegroupementAggregation():void
    {
        if (!isset($_REQUEST['numAggregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'aggrégation transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        if (!isset($_REQUEST['numRegroupement'])){
            MessageFlash::ajouter("warning", "Pas de numéro de regroupement transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        AdministrateurRepository::supprimerRegroupementAggregation($_REQUEST['numAggregation'], $_REQUEST['numRegroupement']);
    }

    public static function getAggregationsAccessible(): array
    {
        return AdministrateurRepository::getAggregationsAccessible(ConnexionUtilisateur::getLoginUtilisateurConnecte());
    }

    public static function afficherListeAggregation():void{
        $aggregations = self::getAggregationsAccessible();
        self::afficherVueGenerale([
            "aggregations" => $aggregations,
            "titre" => "Liste d'aggrégations",
            "cheminCorpsVue" => "utilisateur/listeAggregations.php"
        ]);
    }

    public static function afficherContenuAggregation():void{
        if (!isset($_REQUEST['numAggregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'aggrégation transmis");
            self::redirectionVersActionURL("afficherListeAggregation","administrateur");
        }
        $numAggregation = $_REQUEST['numAggregation'];
        $aggregation = AdministrateurRepository::recupererAggregation($numAggregation);
        $regroupements = AdministrateurRepository::recuperRegroupementsAggregation($numAggregation);
        $regroupementsPossibleAjouter = AdministrateurRepository::recupererRegroupementPossibleAjouter($numAggregation);
        self::afficherVueGenerale([
            "aggregation" => $aggregation,
            "regroupements" => $regroupements,
            "regroupementsPossibleAjouter" => $regroupementsPossibleAjouter,
            "titre" => $aggregation->getNumero(),
            "cheminCorpsVue" => "utilisateur/detailAggregation.php"
        ]);
    }
}
