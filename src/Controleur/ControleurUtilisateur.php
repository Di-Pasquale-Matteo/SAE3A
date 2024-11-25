<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\MotDePasse;
use App\Jicursum\Modele\DataObject\Utilisateur;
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

    public static function afficherVueGenerale(array $parametres = []): void
    {
        self::afficherVue('vueGenerale.php', $parametres);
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
        $utilisateur = (new $nomClasseRepository())->recupererParClePrimaire($loginUtilisateur);
        if(!MotDePasse::verifier($_REQUEST['mdp'],$utilisateur->getMdp())){
            MessageFlash::ajouter('warning', "Login et/ou mot de passe incorrect");
            self::redirectionVersActionURL("authentification","utilisateur");
        }
        ConnexionUtilisateur::connecter($loginUtilisateur, $typeUtilisateur);
        /** @var ControleurUtilisateur $controleurType */
        $controleurType = 'App\Jicursum\Controleur\Controleur' . ucfirst($typeUtilisateur);
        if ($typeUtilisateur == 'ecole'){
            /** @var ControleurEcole $controleurType */
            $controleurType::preparerAutorisationsAccesCompteEtudiants();
        }
        $controleurType::afficherVueParDefaut();
    }


    public static function afficherVueParDefaut(){
        self::authentification();
    }

    public static function afficherListe() : void {
        $etudiants = UtilisateurRepository::recupererListeEtudiants($_REQUEST['recherche']?? '');
        $gestionPage = self::gererPageAfficher(
            $etudiants,
            isset($_REQUEST["numeroPage"]) ? $_REQUEST["numeroPage"] : 1,
            20);
        self::afficherVueGenerale([
            "etudiants" => $gestionPage[0],
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "numeroPage" => $gestionPage[1],
            "pagePrecedente" => $gestionPage[2],
            "pageSuivante" => $gestionPage[3],
        ]);
    }

    public static function gererPageAfficher(array $etudiants, int $numeroPage, int $taillePage): array {
        if ($numeroPage>0){
            while (($numeroPage-1)*$taillePage > sizeof($etudiants)){
                $numeroPage--;
            }
        } else $numeroPage = 1;
        $pagePrecedente = $numeroPage>1;
        $pageSuivante = $numeroPage*$taillePage < sizeof($etudiants);
        $pageEtudiants = [];
        for ($i = ($numeroPage-1)*$taillePage; $i<$numeroPage*$taillePage && $i<sizeof($etudiants); $i++) {
            $pageEtudiants[$i] = $etudiants[$i];
        }
        $aEnvoyerDansListe = [];
        $aEnvoyerDansListe[0] = $pageEtudiants;
        $aEnvoyerDansListe[1] = $numeroPage;
        $aEnvoyerDansListe[2] = $pagePrecedente;
        $aEnvoyerDansListe[3] = $pageSuivante;
        return $aEnvoyerDansListe;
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
        $etudiant = EtudiantRepository::recupererEtudiantParLogin($loginEtudiant);
        $agregations = ControleurAdministrateur::getAgregationsAccessible();
        $avisPoursuitesEtudes=(new EtudiantRepository())->recupererPoursuitesEtudes($etudiant);
        $avisPossibles = UtilisateurRepository::recupererAvisPossibles();

        self::afficherVueGenerale(["cheminCorpsVue"=>"utilisateur/vueProfilEtudiant.php",
            "etudiant"=>$etudiant,
            "agregations"=>$agregations,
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
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        UtilisateurRepository::creerAgregation($_GET['numAgregation'],$_GET['nomAgregation']??null, $auteur);
    }

    public static function supprimerAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        UtilisateurRepository::supprimerAgregation($_GET['numAgregation']);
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
        UtilisateurRepository::ajouterRegroupementAgregation($_GET['numAgregation'], $_GET['numRegroupement'], $_GET['coefficient']);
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
        UtilisateurRepository::supprimerRegroupementAgregation($_GET['numAgregation'], $_GET['numRegroupement']);
    }

    public static function getAgregationsAccessible(): array
    {
        return UtilisateurRepository::getAgregationsAccessible(ConnexionUtilisateur::getLoginUtilisateurConnecte());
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
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $numAgregation = $_GET['numAgregation'];
        $agregation = UtilisateurRepository::recupererAgregation($numAgregation);
        $regroupements = UtilisateurRepository::recuperRegroupementsAgregation($numAgregation);
        $regroupementsPossibleAjouter = UtilisateurRepository::recupererRegroupementPossibleAjouter($numAgregation);
        self::afficherVueGenerale([
            "agregation" => $agregation,
            "regroupements" => $regroupements,
            "regroupementsPossibleAjouter" => $regroupementsPossibleAjouter,
            "titre" => $agregation->getNumero(),
            "cheminCorpsVue" => "utilisateur/detailAgregation.php"
        ]);
    }

    public static function ajouterAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        UtilisateurRepository::creerAgregation($_GET['numAgregation'],$_GET['nomAgregation']??null, $auteur);
    }

    public static function supprimerAgregation():void
    {
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        UtilisateurRepository::supprimerAgregation($_GET['numAgregation']);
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
        UtilisateurRepository::ajouterRegroupementAgregation($_GET['numAgregation'], $_GET['numRegroupement'], $_GET['coefficient']);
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
        UtilisateurRepository::supprimerRegroupementAgregation($_GET['numAgregation'], $_GET['numRegroupement']);
    }

    public static function getAgregationsAccessible(): array
    {
        return UtilisateurRepository::getAgregationsAccessible(ConnexionUtilisateur::getLoginUtilisateurConnecte());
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
        if (!isset($_GET['numAgregation'])){
            MessageFlash::ajouter("warning", "Pas de numéro d'agrégation transmis");
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }
        $numAgregation = $_GET['numAgregation'];
        $agregation = UtilisateurRepository::recupererAgregation($numAgregation);
        $regroupements = UtilisateurRepository::recuperRegroupementsAgregation($numAgregation);
        $regroupementsPossibleAjouter = UtilisateurRepository::recupererRegroupementPossibleAjouter($numAgregation);
        self::afficherVueGenerale([
            "agregation" => $agregation,
            "regroupements" => $regroupements,
            "regroupementsPossibleAjouter" => $regroupementsPossibleAjouter,
            "titre" => $agregation->getNumero(),
            "cheminCorpsVue" => "utilisateur/detailAgregation.php"
        ]);
    }

}
