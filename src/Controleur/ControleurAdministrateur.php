<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\AdministrateurRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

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
        $ecoles = (new EcoleRepository())->recupererDemandesEcoles();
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
        $ecole = (new EcoleRepository())->recupererDemandesEcoleParLogin($login);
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
        $ecole = (new EcoleRepository())->recupererDemandesEcoleParLogin($_REQUEST['login']);
        EcoleRepository::refuserDemande($ecole);
        Email::envoyerEmailDemandeCreationCompteRefuser($ecole);
        MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($login)." a bien été refusée !");
        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
    }

    public static function afficherVueParDefaut(): void
    {
        self::afficherListe();
    }

    public static function getNomControleur(): string
    {
        return 'administrateur';
    }

    public static function getBoutonsNav(): array
    {
        return [
            "Listes" => [
                "Liste des étudiants" => "afficherListe",
                "Liste des agrégations" => "afficherListeAgregation",
                "Liste des poursuites d'études" => "afficherListePoursuiteEtude",
                "Gestion des Utilisateurs" => "afficherGestionUtilisateurs",
            ],
            "Importer des notes" => "afficherImporterNotes",
            "Demandes de création de compte" => "afficherDemandesCreations",
        ];
    }

    public static function afficherGestionUtilisateurs() : void {
        $typeUtilisateur = $_REQUEST['typeUtilisateur'] ?? "etudiant";
        $nomRepository = 'App\Jicursum\Modele\Repository\\'.ucfirst($typeUtilisateur).'Repository';

        try {
            $utilisateurs = ((new $nomRepository())->recuperer());
        } catch (\Error) {
            if(!class_exists($nomRepository))
                MessageFlash::ajouter('info',$typeUtilisateur." n'est pas un type d'utilisateur valide.");
            unset($_REQUEST['typeUtilisateur']);
            self::afficherGestionUtilisateurs();
        }

        self::afficherVueGenerale([
            "titre" => "Gestion des Utilisateurs",
            "cheminCorpsVue" => "administrateur/gestionUtilisateurs.php",
            "utilisateurs" => $utilisateurs,
            "typeUtilisateur" => $typeUtilisateur
        ]);
    }

    /******* Méthodes CRUD *****/
    public static function supprimer(){
        $login = $_REQUEST['login'];
        $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
        $nomRepository = 'App\Jicursum\Modele\Repository\\'.ucfirst($type).'Repository';
        /** @var AbstractRepository $nomRepository */
        (new $nomRepository())->supprimerParClePrimaire($login);
        MessageFlash::ajouter("success", ucfirst($type)." $login supprimé");
        ControleurUtilisateur::redirectionVersActionURL("afficherGestionUtilisateurs&type=$type","administrateur");
    }

    /************ **************/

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
            $i++;
            $poursuiteEtudes = $choix[0];
            $avis = $choix[1];
            AdministrateurRepository::modifierAvisPoursuiteEtudes($poursuiteEtudes,$loginEtudiant,$avis, 1);
        }

        MessageFlash::ajouter("success", "Avis modifiés");
        ControleurUtilisateur::redirectionVersActionURL("afficherNotes&loginEtudiant=$loginEtudiant","utilisateur");
    }

    public static function ajouterAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        AgregationRepository::creerAgregation(new Agregation($_GET['numAgregation'],$_GET['nomAgregation']??null, $auteur));
    }

    public static function supprimerAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AgregationRepository::supprimerAgregation($_GET['numAgregation']);
        MessageFlash::ajouter("success", "Agrégation supprimée");
        self::redirectionVersActionURL("afficherListeAgregation","administrateur");
    }

    public static function ajouterRegroupementAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        if (!isset($_GET['numRegroupement'])){
            MessageFlash::ajouter("warning", "Pas de numéro de regroupement transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        if (!isset($_GET['coefficient'])){
            MessageFlash::ajouter("warning", "Pas de numéro de coefficient transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AgregationRepository::ajouterRegroupementAgregation($_GET['numAgregation'], $_GET['numRegroupement'], $_GET['coefficient']);
    }

    public static function supprimerRegroupementAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        if (!isset($_GET['numRegroupement'])){
            MessageFlash::ajouter("warning", "Pas de numéro de regroupement transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AgregationRepository::supprimerRegroupementAgregation($_GET['numAgregation'], $_GET['numRegroupement']);
    }

    /**
     * Correspond à l'action du formulaire pour la page permettant de paramétrer l'avis automatique
     * des poursuites d'Études en fonctions des notes d'Agrégations des Étudiants.
     */
    public static function stockerParametresAvis():void{
        if (!isset($_REQUEST['poursuiteEtude']) || !AdministrateurRepository::estPoursuite($_REQUEST['poursuiteEtude'])){
            MessageFlash::ajouter("warning","Le nom de la poursuite d'étude est manquant ou n'existe pas");
            self::redirectionVersActionURL("afficherListePoursuiteEtude","administrateur"); // nom de l'action du controleur pour afficher la liste des poursuites d'étude
            return;
        }
        if (!isset($_REQUEST["numeroAgregation"]) || !AgregationRepository::estAgregation($_REQUEST['numeroAgregation'])){
            MessageFlash::ajouter("warning","Le numéro de l'agrégation est manquant ou n'existe pas");
            self::redirectionVersActionURL("afficherFormulaireParametreAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
            return;
        }
        if (!isset($_REQUEST['labelAvisFin'])){
            MessageFlash::ajouter("warning","Il manque l'avis final");
            self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
            return;
        }
        $i = 1;
        $avisValeurs = [];
        while(isset($_REQUEST['labelAvis'.$i]) && isset($_REQUEST['valeurMin'.$i])){
            $labelAvis = $_REQUEST['labelAvis'.$i];
            $valeurMin = $_REQUEST['valeurMin'.$i];
            if (!AdministrateurRepository::estAvis($labelAvis)){
                MessageFlash::ajouter("warning","L'avis $labelAvis n'existe pas");
                self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
                return;
            }
            if (isset($avisValeurs[$labelAvis])){
                MessageFlash::ajouter("info","L'avis $labelAvis est utilisé plusieures fois");
                self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
                return;
            }
            if (!is_numeric($valeurMin) || floatval($valeurMin) <= 0 || floatval($valeurMin) > 20){
                MessageFlash::ajouter("warning","La valeur $labelAvis n'est pas un nombre valide");
                self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
                return;
            }
            if (in_array($valeurMin,$avisValeurs)){
                MessageFlash::ajouter("info","La valeur $valeurMin est utilisé plusieures fois");
                self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
                return;
            }
            $avisValeurs[$labelAvis] = $valeurMin;
            $i++;
        }
        $labelAvis = $_REQUEST['labelAvisFin'];
        if (!AdministrateurRepository::estAvis($labelAvis)){
            MessageFlash::ajouter("warning","L'avis $labelAvis n'existe pas");
            self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
            return;
        }
        if (isset($avisValeurs[$labelAvis])){
            MessageFlash::ajouter("info","L'avis $labelAvis est utilisé plusieures fois");
            self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
            return;
        }
        $avisValeurs[$labelAvis] = 0;

        AdministrateurRepository::stockerPlusieursParametresAvis($_REQUEST['poursuiteEtude'], $_REQUEST['numeroAgregation'], $avisValeurs);

        AdministrateurRepository::appliquerParametresAvis($_REQUEST['poursuiteEtude'], $_REQUEST['numeroAgregation']);

        MessageFlash::ajouter("success",count($avisValeurs) . " paramètres ont été affécté à la poursuite d'étude " . $_REQUEST['poursuiteEtude']);
        self::redirectionVersActionURL("afficherListePoursuiteEtude","administrateur"); // nom de l'action du controleur pour afficher la liste des poursuites d'étude
        //http://localhost/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=stockerParametresAvis&poursuiteEtude=Master%20en%20management&numeroAgregation=P2&labelAvis1=Favorable&valeurMin1=16.0
    }

    public static function afficherListePoursuiteEtude():void{
        $poursuitesEtudes = AdministrateurRepository::recupererNomsPoursuitesEtude();
        self::afficherVueGenerale(["titre"=>"Liste des poursuites d'étude","cheminCorpsVue" => "administrateur/listePoursuitesEtude.php","poursuitesEtude" => $poursuitesEtudes ]);
        //http://localhost/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=afficherListePoursuiteEtude
    }

    public static function afficherFormulaireParametresAvis():void{
        if (!isset($_REQUEST['poursuiteEtude'])){
            MessageFlash::ajouter("warning", "La poursuite d'étude est manquante");
            self::redirectionVersActionURL("afficherListePoursuiteEtude","administrateur");
            return;
        }
        $agregationPoursuiteSelectionne = AdministrateurRepository::recupererPoursuiteEtudeParNom($_REQUEST['poursuiteEtude'])[0];
        $agregations = (new AgregationRepository())->recuperer();
        $avis = UtilisateurRepository::recupererAvisPossibles();
        self::afficherVueGenerale(["titre"=>"Paramètre des avis",
            "cheminCorpsVue"=>"administrateur/formulaireParametresAvis.php",
            "agregationPoursuiteSelectionne"=>$agregationPoursuiteSelectionne,
            "agregations"=>$agregations,
            "avis"=>$avis,
            "poursuiteEtude"=>$_REQUEST['poursuiteEtude']
            ]);
    }

    public function ajouterAdministrateur() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'];
            $mdp = $_POST['mdp'];
            $email = $_POST['email'] ?? null;
            $emailAValider = $_POST['emailAValider'] ?? null;
            $nonce = $_POST['nonce'] ?? null;

            // Création d'un objet Administrateur
            $administrateur = new Administrateur($login, $mdp, $email, $emailAValider, $nonce);

            // Appel à la méthode ajouter du repository
            $administrateurRepository = new AdministrateurRepository();
            $administrateurRepository->ajouter($administrateur);

            // Redirection ou message de succès
            header("Location: " . $urlAbsolu . "?controleur=utilisateur&action=lister");
            exit();
        }
    }

    public function ajouterEcole() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginEcole = $_POST['loginEcole'];
            $mdpEcole = $_POST['mdpEcole'];
            $emailEcole = $_POST['emailEcole'] ?? null;
            $emailAValiderEcole = $_POST['emailAValiderEcole'] ?? null;
            $nonceEcole = $_POST['nonceEcole'] ?? null;

            // Création d'un objet Ecole
            $ecole = new Ecole($loginEcole, $mdpEcole, $emailEcole, $emailAValiderEcole, $nonceEcole);

            // Appel à la méthode ajouter du repository
            $ecoleRepository = new EcoleRepository();
            $ecoleRepository->ajouter($ecole);

            // Redirection ou message de succès
            header("Location: " . $urlAbsolu . "?controleur=utilisateur&action=lister");
            exit();
        }
    }
}
