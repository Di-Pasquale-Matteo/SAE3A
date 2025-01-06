<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Exceptions\AlreadyTakenException;
use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\FileImportException;
use App\Jicursum\Exceptions\FileProcessingException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Exceptions\InsertionException;
use App\Jicursum\Exceptions\MissingInformationException;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Administrateur;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Professeur;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\AdministrateurRepository;
use App\Jicursum\Modele\Repository\ProfesseurRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use JetBrains\PhpStorm\NoReturn;

class ControleurAdministrateur extends ControleurUtilisateur
{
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

    public static function afficherImporterNotes() : void
    {
        self::afficherVueGenerale([
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php"
        ]);
    }

    public static function importerFichierNotes(): void
    {
        try {
            // Initialisation du fichier de progression
            self::initialiserProgression();
            $filePath = AdministrateurRepository::importerFichierNotes();
            $donneesAInserer = AdministrateurRepository::traiterExcel($filePath);
            // Suppression du fichier temporaire
            unlink($filePath);
            $nbNotesInserees = AdministrateurRepository::insererDansBaseDeDonnees($donneesAInserer);

            MessageFlash::ajouter("success", "Insertion réussie | $nbNotesInserees notes insérées.");
        } catch (FileImportException $e) {
            MessageFlash::ajouter("warning", "Erreur d'importation du fichier : " . $e->getMessage());
        } catch (FileProcessingException $e) {
            MessageFlash::ajouter("warning", "Erreur de traitement : " . $e->getMessage());
        } catch (InsertionException $e) {
            MessageFlash::ajouter("warning", "Erreur d'insertion : " . $e->getMessage());
        }

        self::redirectionVersActionURL("afficherImporterNotes", "administrateur");
    }

    public static function initialiserProgression(): void
    {
        file_put_contents(__DIR__ . '/../../temp/progress.txt', json_encode(['total' => 1, 'current' => 0]));
    }

    public static function afficherDemandesCreations() : void {
        $ecoles = (new EcoleRepository())->recupererDemandesEcoles();
        self::afficherVueGenerale([
            "ecoles" => $ecoles,
            "titre" => "Liste des demandes",
            "cheminCorpsVue" => "administrateur/demandesCreation.php"
        ]);
    }

    #[NoReturn]
    public static function accepterDemande(): void
    {
        self::gererDemandeEcole(true);
    }

    #[NoReturn]
    public static function refuserDemande(): void
    {
        self::gererDemandeEcole(false);
    }

    #[NoReturn]
    private static function gererDemandeEcole(bool $estAcceptee): void {
        if (!isset($_REQUEST['login'])){
            MessageFlash::ajouter('warning','Erreur de login');
            self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
        }

        $loginHTML = htmlspecialchars($_REQUEST['login']);
        $ecole = (new EcoleRepository())->recupererDemandesEcoleParLogin($_REQUEST['login']);
        if($estAcceptee) {
            EcoleRepository::accepterDemande($ecole);
            Email::envoyerEmailDemandeCreationCompteAccepter($ecole);
            MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($loginHTML)." a bien été acceptée !");
        } else {
            EcoleRepository::refuserDemande($ecole);
            Email::envoyerEmailDemandeCreationCompteRefuser($ecole);
            MessageFlash::ajouter("success","La demande de l'école ".htmlspecialchars($loginHTML)." a bien été refusée !");
        }

        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
    }

    public static function afficherGestionUtilisateurs() : void {
        $typeUtilisateur = $_REQUEST['typeUtilisateur'] ?? "etudiant";
        $typeACreer = $_REQUEST['typeACreer'] ?? "professeur";
        $nomRepository = 'App\Jicursum\Modele\Repository\\'.ucfirst($typeUtilisateur).'Repository';

        if(!class_exists($nomRepository)){
            MessageFlash::ajouter('info',$typeUtilisateur." n'est pas un type d'utilisateur valide.");
            unset($_REQUEST['typeUtilisateur']);
            self::afficherGestionUtilisateurs();
        }

        $utilisateurs = ((new $nomRepository())->recuperer());

        self::afficherVueGenerale([
            "titre" => "Gestion des Utilisateurs",
            "cheminCorpsVue" => "administrateur/gestionUtilisateurs.php",
            "utilisateurs" => $utilisateurs,
            "typeUtilisateur" => $typeUtilisateur,
            "typeACreer" => $typeACreer,
        ]);
    }

    #[NoReturn]
    public static function supprimerUtilisateur(): void
    {
        try {
            if (!isset($_REQUEST['login']))
                throw new MissingInformationException("Pas de login transmis.");

            $login = $_REQUEST['login'];
            $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomRepository = 'App\Jicursum\Modele\Repository\\'.ucfirst($type).'Repository';
            /** @var AbstractRepository $nomRepository */
            (new $nomRepository())->supprimerParClePrimaire($login);
            MessageFlash::ajouter("success", ucfirst($type)." $login supprimé");
        } catch (IdNotFoundException|MissingInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut", $type);
        }
        self::redirectionVersActionURL("afficherGestionUtilisateurs","administrateur");
    }

    public static function ajouterUtilisateur(): void
    {
        $typeACreer = $_REQUEST['typeACreer'] ?? null;
        if (!$typeACreer) {
            MessageFlash::ajouter("warning", "Type a créer non spécifié.");
            self::afficherGestionUtilisateurs();
            return;
        }

        $login = $_REQUEST['login'];
        $mdp = $_REQUEST['mdp'];
        $email = $_REQUEST['email'] ?? null;

        if ($typeACreer === 'administrateur') {
            $utilisateur = new Administrateur($login, $mdp, $email, "", "");
            $repository = new AdministrateurRepository();
        } elseif ($typeACreer === 'professeur') {
            $nom = $_REQUEST['nom'] ?? '';
            $prenom = $_REQUEST['prenom'] ?? '';
            $utilisateur = new Professeur($login, $mdp, $email, $nom, $prenom, "", "");
            $repository = new ProfesseurRepository();
        } else {
            MessageFlash::ajouter("warning", "Type $typeACreer invalide.");
            self::afficherGestionUtilisateurs();
            return;
        }

        $repository->ajouter($utilisateur);
        MessageFlash::ajouter("success", ucfirst($typeACreer)." $login a bien été créé.");
        self::redirectionVersActionURL("afficherGestionUtilisateurs","administrateur");
    }

    #[NoReturn]
    public static function modifierAvisPoursuiteEtudes(): void
    {
        if (!isset($_REQUEST['loginEtudiant'])) {
            MessageFlash::ajouter("warning", "Pas de login étudiant transmis");
            self::redirectionVersActionURL("afficherListe", "utilisateur");
        }

        $loginEtudiant = $_REQUEST['loginEtudiant'];
        $i = 1;
        try {
            while (isset($_REQUEST["choix$i"])) {
                $choix = explode(":", $_REQUEST["choix$i"]);
                $i++;
                $poursuiteEtudes = $choix[0];
                $avis = $choix[1];
                AdministrateurRepository::modifierAvisPoursuiteEtudes($poursuiteEtudes, $loginEtudiant, $avis, 1);
            }

            MessageFlash::ajouter("success", "Avis modifiés");
        } catch (DatabaseException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }
        ControleurUtilisateur::redirectionVersActionURL(
            "afficherNotes&loginEtudiant=$loginEtudiant", "utilisateur"
        );
    }

    public static function ajouterAgregation(): void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        try {
            AgregationRepository::creerAgregation(
                new Agregation($_GET['numAgregation'], $_GET['nomAgregation'] ?? null, $auteur)
            );
            MessageFlash::ajouter("success", "Agrégation créée");
        } catch (IdNotFoundException|DatabaseException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        } catch (AlreadyTakenException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
        }

        self::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    #[NoReturn]
    public static function supprimerAgregation(): void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        AgregationRepository::supprimerAgregation($_GET['numAgregation']);
        MessageFlash::ajouter("success", "Agrégation supprimée");
        self::redirectionVersActionURL("afficherListeAgregation","administrateur");
    }

    public static function supprimerRegroupementAgregation():void
    {
        try {
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");
            if (!isset($_REQUEST['numRegroupement']))
                throw new MissingInformationException("Pas de numéro de regroupement transmis");

            AgregationRepository::supprimerRegroupementAgregation($_REQUEST['numAgregation'], $_REQUEST['numRegroupement']);
        } catch (DatabaseException|MissingInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }

        $numeroAgregationURL = urlencode($_REQUEST['numAgregation']);
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    /**
     * Correspond à l'action du formulaire pour la page permettant de paramétrer l'avis automatique
     * des poursuites d'Études en fonctions des notes d'Agrégations des Étudiants.
     */
    #[NoReturn]
    public static function stockerParametresAvis():void{
        if(!self::parametrageEstComplet()) {
            if (isset($_REQUEST['poursuiteEtude']))
                self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=" . $_REQUEST['poursuiteEtude'], "administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
            else
                self::redirectionVersActionURL("afficherListePoursuiteEtude", "administrateur");
        }
        $i = 1;
        $avisValeurs = [];
        while(isset($_REQUEST['labelAvis'.$i]) && isset($_REQUEST['valeurMin'.$i])){
            $labelAvis = $_REQUEST['labelAvis'.$i];
            $valeurMin = $_REQUEST['valeurMin'.$i];
            if(!self::avisEstValideUniqueEtExistant($valeurMin,$labelAvis, $avisValeurs))
                self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
            $avisValeurs[$labelAvis] = $valeurMin;
            $i++;
        }
        $labelAvis = $_REQUEST['labelAvisFin'];
        if(!self::avisEstUniqueEtExistant($labelAvis))
            self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=".$_REQUEST['poursuiteEtude'],"administrateur");
        $avisValeurs[$labelAvis] = 0;

        AdministrateurRepository::stockerPlusieursParametresAvis($_REQUEST['poursuiteEtude'], $_REQUEST['numeroAgregation'], $avisValeurs);
        AdministrateurRepository::appliquerParametresAvis($_REQUEST['poursuiteEtude'], $_REQUEST['numeroAgregation']);

        MessageFlash::ajouter("success",count($avisValeurs) . " paramètres ont été affécté à la poursuite d'étude " . $_REQUEST['poursuiteEtude']);
        self::redirectionVersActionURL("afficherListePoursuiteEtude","administrateur"); // nom de l'action du controleur pour afficher la liste des poursuites d'étude
        //http://localhost/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=stockerParametresAvis&poursuiteEtude=Master%20en%20management&numeroAgregation=P2&labelAvis1=Favorable&valeurMin1=16.0
    }

    private static function parametrageEstComplet(): bool
    {
        if (!isset($_REQUEST['poursuiteEtude']) || !AdministrateurRepository::estPoursuite($_REQUEST['poursuiteEtude'])){
            MessageFlash::ajouter("warning","Le nom de la poursuite d'étude est manquant ou n'existe pas");
            return false;
        }
        if (!isset($_REQUEST["numeroAgregation"]) || !AgregationRepository::estAgregation($_REQUEST['numeroAgregation'])){
            MessageFlash::ajouter("warning","Le numéro de l'agrégation est manquant ou n'existe pas");
            return false;
        }
        if (!isset($_REQUEST['labelAvisFin'])){
            MessageFlash::ajouter("warning","Il manque l'avis final");
            return false;
        }
        return true;
    }

    private static function avisEstUniqueEtExistant(string $labelAvis): bool
    {
        if (!AdministrateurRepository::estAvis($labelAvis)){
            MessageFlash::ajouter("warning","L'avis $labelAvis n'existe pas");
            return false;
        }
        if (isset($avisValeurs[$labelAvis])){
            MessageFlash::ajouter("info","L'avis $labelAvis est utilisé plusieurs fois");
            return false;
        }
        return true;
    }

    private static function avisEstValideUniqueEtExistant($valeurMin, string $labelAvis, array $avisValeurs): bool
    {
        if (!is_numeric($valeurMin) || floatval($valeurMin) <= 0 || floatval($valeurMin) > 20){
            MessageFlash::ajouter("warning","La valeur $labelAvis n'est pas un nombre valide");
            return false;
        }
        if (in_array($valeurMin,$avisValeurs)){
            MessageFlash::ajouter("info","La valeur $valeurMin est utilisé plusieures fois");
            return false;
        }
        return self::avisEstUniqueEtExistant($labelAvis);
    }

    public static function afficherListePoursuiteEtude():void{
        $poursuitesEtudes = AdministrateurRepository::recupererNomsPoursuitesEtude();
        self::afficherVueGenerale([
            "titre"=>"Liste des poursuites d'étude",
            "cheminCorpsVue" => "administrateur/listePoursuitesEtude.php",
            "poursuitesEtude" => $poursuitesEtudes
        ]);
        //http://localhost/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=afficherListePoursuiteEtude
    }

    public static function afficherFormulaireParametresAvis(): void
    {
        if (!isset($_REQUEST['poursuiteEtude'])) {
            MessageFlash::ajouter("warning", "La poursuite d'étude est manquante");
            self::redirectionVersActionURL("afficherListePoursuiteEtude", "administrateur");
        }

        $agregationPoursuiteSelectionne = AdministrateurRepository::recupererPoursuiteEtudeParNom($_REQUEST['poursuiteEtude'])[0];
        $agregations = (new AgregationRepository())->recuperer();
        $avis = UtilisateurRepository::recupererAvisPossibles();

        self::afficherVueGenerale(["titre" => "Paramètre des avis",
            "cheminCorpsVue" => "administrateur/formulaireParametresAvis.php",
            "agregationPoursuiteSelectionne" => $agregationPoursuiteSelectionne,
            "agregations" => $agregations,
            "avis" => $avis,
            "poursuiteEtude" => $_REQUEST['poursuiteEtude']
        ]);
    }
}
