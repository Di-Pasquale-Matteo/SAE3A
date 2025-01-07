<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\MotDePasse;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteAccessibleEcole;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteRecherche;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteTriee;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteTrieeParAgregation;
use App\Jicursum\Modele\Repository\AdministrateurRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

abstract class ControleurUtilisateur
{

    private static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        /** @var ControleurUtilisateur $classeControleur */
        $classeControleur = self::nomClasseControleur(ConnexionUtilisateur::getTypeUtilisateurConnecte());
        $boutons_nav = $classeControleur::getBoutonsNav();
        $messagesFlash = MessageFlash::lireTousMessages();
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    protected static function afficherVueGenerale(array $parametres = []): void
    {
        self::afficherVue('vueGenerale.php', $parametres);
    }

    public static function personneConnecte(): bool{
        if (!ConnexionUtilisateur::estConnecte()){
            MessageFlash::ajouter('warning', "Vous n'êtes pas connecté");
            self::redirectionVersActionURL("authentification","utilisateur");
            return true;
        }
        return false;
    }

    public static function authentification(): void{
        ConnexionUtilisateur::deconnecter();
        self::afficherVueGenerale(["titre" => "Authentification", "cheminCorpsVue" => "utilisateur/authentification.php"]);
    }

    public static function verifierAuthentification(): void
    {
        if (!isset($_REQUEST["login"]) || !isset($_REQUEST["mdp"])) {
            MessageFlash::ajouter('warning', "Login et/ou mot de passe manquant");
            self::redirectionVersActionURL("authentification","utilisateur");
        }
        $loginUtilisateur = $_REQUEST['login'];
        $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($loginUtilisateur);
        $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new $nomClasseRepository())->recupererParClePrimaire($loginUtilisateur); // Fabrique ?
        if(!MotDePasse::verifier($_REQUEST['mdp'],$utilisateur->getMdp())){
            MessageFlash::ajouter('warning', "Login et/ou mot de passe incorrect");
            self::redirectionVersActionURL("authentification","utilisateur");
        }ConnexionUtilisateur::connecter($loginUtilisateur, $typeUtilisateur);
        /** @var ControleurUtilisateur $controleurType */
        $controleurType = 'App\Jicursum\Controleur\Controleur' . ucfirst($typeUtilisateur);
        if ($typeUtilisateur == 'ecole'){
            /** @var ControleurEcole $controleurType */
            $controleurType::preparerAutorisationsAccesCompteEtudiants();
        }
        $controleurType::afficherVueParDefaut();
    }

    public static function afficherVueParDefaut(): void
    {
        self::authentification();
    }

    public static function afficherListe() : void {
        self::personneConnecte();
        if(ConnexionUtilisateur::getTypeUtilisateurConnecte() == 'etudiant'){
            MessageFlash::ajouter('info','Vous n`avez pas accès à la liste étudiante');
            self::redirectionVersActionURL("afficherNotes","utilisateur");
        }

        $numeroPage = $_REQUEST["numeroPage"] ?? 1;
        $recherche = $_REQUEST['recherche']?? '';
        $nbEtudiantPage = 20 ; // à mettre en variable de session

        if (isset($_REQUEST['filtreAccessible']) && $_REQUEST['filtreAccessible'] == 'true'){
            $listeFactory = new ListeEtudianteAccessibleEcole($numeroPage, $nbEtudiantPage, ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }
        elseif (isset($_REQUEST['filtrerAgregation'])){
            $loginEcole = "";
            if (ConnexionUtilisateur::getTypeUtilisateurConnecte() == 'ecole'){
                $loginEcole = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            }
            $listeFactory = new ListeEtudianteTrieeParAgregation($numeroPage, $nbEtudiantPage, $_REQUEST['filtrerAgregation'],$_REQUEST['TriCroissant'],$loginEcole);
        }
        else {
            $listeFactory = new ListeEtudianteRecherche($numeroPage, $nbEtudiantPage, $recherche);
        }
        if (isset($_REQUEST['filtreTri'])){
            $listeFactory = new ListeEtudianteTriee($_REQUEST['filtreTri'], $_REQUEST['TriCroissant'], $listeFactory);
        }


        $etudiants =  $listeFactory->getListeEtudiante();
        $estDernierePage = $listeFactory->estDernierePage();

        $nomsColonnes = ['colonne-prenom', 'colonne-nom',"colonne-num-etudiant","colonne-parcours","colonne-mail","colonne-profil"]; // vraiment pas possible de faire mieux?
        $numsDeChaqueAgregations = empty($etudiants) ? [] : array_values($etudiants)[0]->getTabAgregationEtudiant();
        foreach ($numsDeChaqueAgregations as $tabAgregEtudiant){ // gérer le cas de liste vite
            $nomsColonnes[] = "colonne-agreg-".$tabAgregEtudiant->getNumeroAgregation();
        }
        $colonneAffiche = [];
        foreach ($nomsColonnes as $colonne){
            if(ConnexionUtilisateur::aColonneAffiche() && isset(ConnexionUtilisateur::getColonneAffiche()[$colonne])){
                $colonneAffiche[$colonne] = ConnexionUtilisateur::getColonneAffiche()[$colonne];
            }
            else {
                $colonneAffiche[$colonne] = true;
            }
        }
        self::afficherVueGenerale([
            "etudiants" => $etudiants,
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "numeroPage" => $numeroPage,
            "pagePrecedente" => $numeroPage>1,
            "pageSuivante" => !$estDernierePage,
            "colonneAffiche" =>$colonneAffiche,
        ]);
    }

    public static function afficherFormulaireCreationCompte(): void
    {
        self::afficherVueGenerale(["titre"=>"Demande de création de compte","cheminCorpsVue" => "ecole/formulaireCreationEcole.php"]);
    }

    private static function nomClasseControleur(String $nomControleur) {
        return 'App\Jicursum\Controleur\\Controleur' . ucfirst($nomControleur);
    }

   protected static function getNomControleur(): string
   {
       return 'utilisateur';
   }

   protected static function getBoutonsNav(): array
   {
       $boutons_nav = array(
           "Se connecter" => "authentification",
           "Crée un compte" => "afficherFormulaireCreationCompte"
       );
       return $boutons_nav;
   }

    static function debugQuery($sql, $params) {
        foreach ($params as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }

    public static function seConnecterEnTantQue(String $controleur){
        self::afficherVueGenerale(["titre" => "Connecté en tant que $controleur", "cheminCorpsVue" => "liste.php", 'controleur' => $controleur]);
    }

    public static function afficherNotes(): void{
        self::personneConnecte();
        if (!isset($_REQUEST['loginEtudiant'])) {
            if (ConnexionUtilisateur::getTypeUtilisateurConnecte() != 'etudiant') {
                MessageFlash::ajouter('warning', 'Erreur de login');
                self::redirectionVersActionURL("afficherVueParDefaut", ConnexionUtilisateur::getTypeUtilisateurConnecte());
            }
            $loginEtudiant = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        }
        else{
            $loginEtudiant = $_REQUEST['loginEtudiant'];
        }

        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire(($loginEtudiant));
        $moyennes = EtudiantRepository::recupererMoyennes($etudiant);
        /** @var Agregation[] $agregations */
        $agregations = AgregationRepository::getAgregationsAccessible();
        $notesAgregations = [];
        foreach ($agregations as $agregation) {
            $numAgregation = $agregation->getNumero();
            $notesAgregations[$numAgregation] = AgregationRepository::recupererNoteAgregation($numAgregation,$loginEtudiant);
        }
        $avisPoursuitesEtudes=(new EtudiantRepository())->recupererPoursuitesEtudes($etudiant);
        $avisPossibles = UtilisateurRepository::recupererAvisPossibles();

        self::afficherVueGenerale(["cheminCorpsVue"=>"utilisateur/vueProfilEtudiant.php",
            "etudiant"=>$etudiant,
            "moyennes"=>$moyennes,
            "agregations"=>$agregations,
            "notesAgregations"=>$notesAgregations,
            "avisPoursuitesEtudes"=>$avisPoursuitesEtudes,
            "avisPossibles"=>$avisPossibles,
            "titre"=>"Profil de " . $etudiant->getPrenomEtudiant(). " ". $etudiant->getNomEtudiant()]);
    }

    public static function redirectionVersURL(String $url){
        header("Location: $url");
        exit();
    }

    public static function redirectionVersActionURL(String $action, String $controleur){
        self::redirectionVersURL(ConfigurationSite::getURLAbsolue()."?action=$action&controleur=$controleur");
    }

    public static function ajouterAgregation():void
    {
        self::personneConnecte();
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        AgregationRepository::creerAgregation(new Agregation($_GET['numAgregation'],$_GET['nomAgregation']??null, $auteur));
    }

    public static function supprimerAgregation():void
    {
        self::personneConnecte();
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
        self::personneConnecte();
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
        self::personneConnecte();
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

    public static function afficherListeAgregation():void{
        self::personneConnecte();
        $agregations = AgregationRepository::getAgregationsAccessible();
        self::afficherVueGenerale([
            "agregations" => $agregations,
            "titre" => "Liste d'agrégations",
            "cheminCorpsVue" => "utilisateur/listeAgregations.php"
        ]);
    }

    public static function afficherContenuAgregation():void{
        self::personneConnecte();
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $numAgregation = $_GET['numAgregation'];
        $agregation = (new AgregationRepository)->recupererAgregation($numAgregation);
        $loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $loginAuteur = $agregation->getLoginAuteur();
        if ($loginAuteur != $loginConnecte &&
            (ConnexionUtilisateur::getTypeUtilisateurConnecte() != "administrateur" ||
                UtilisateurRepository::recupererTypeUtilisateurParLogin($loginAuteur) != "administrateur")){
            MessageFlash::ajouter("warning", "Vous n'avez pas les droits pour afficher cette Agregation");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $regroupements = AgregationRepository::recuperRegroupementsAgregation($numAgregation);
        $regroupementsPossibleAjouter = AgregationRepository::recupererRegroupementPossibleAjouter($numAgregation);
        self::afficherVueGenerale([
            "agregation" => $agregation,
            "regroupements" => $regroupements,
            "regroupementsPossibleAjouter" => $regroupementsPossibleAjouter,
            "titre" => $agregation->getNumero(),
            "cheminCorpsVue" => "utilisateur/detailAgregation.php"
        ]);
    }

    public static function updateColonneAffiche():void{
        // Lire les données JSON envoyées par JavaScript
        $colonneAffiche = json_decode(file_get_contents('php://input'), true);
        $_SESSION['colonneAffiche'] = $colonneAffiche;
    }

    public static function afficherFormulaireModificationMdp():void{
        self::personneConnecte();
        self::afficherVueGenerale([
            "titre" => "Modifier le mot de passe",
            "login" => ConnexionUtilisateur::getLoginUtilisateurConnecte(),
            "cheminCorpsVue" => "utilisateur/formulaireModificationMdp.php",
            ]);
    }

    public static function modifierMotDePasse():void{
        self::personneConnecte();
        if (!isset($_REQUEST['mdpAncien']) || !isset($_REQUEST['mdpNouveau']) || !isset($_REQUEST['mdpDouble'])){
            MessageFlash::ajouter("warning", "Manque d'information");
            self::redirectionVersActionURL("afficherFormulaireModificationMdp","utilisateur");
            return;
        }
        if ($_REQUEST['mdpNouveau'] != $_REQUEST['mdpDouble']){
            MessageFlash::ajouter("info", "Les mots de passe ne correspondent pas");
            self::redirectionVersActionURL("afficherFormulaireModificationMdp","utilisateur");
            return;
        }
        if ($_REQUEST['mdpAncien'] == $_REQUEST['mdpNouveau']){
            MessageFlash::ajouter("info", "Le nouveau mot de passe ne peut pas être identique à l'ancien");
            self::redirectionVersActionURL("afficherFormulaireModificationMdp","utilisateur");
            return;
        }
        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
        $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
        $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
        if (!MotDePasse::verifier($_REQUEST['mdpAncien'],$utilisateur->getMdp())){
            MessageFlash::ajouter("info", "Ancien mot de passe incorrect");
            self::redirectionVersActionURL("afficherFormulaireModificationMdp","utilisateur");
            return;
        }
        UtilisateurRepository::modifierMdp($utilisateur, MotDePasse::hacher($_REQUEST['mdpNouveau']));
        MessageFlash::ajouter("success","Le mot de passe à été changé");
        self::redirectionVersActionURL("afficherVueParDefaut",$typeUtilisateur);
    }
}
