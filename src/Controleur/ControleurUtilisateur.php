<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

class ControleurUtilisateur
{

    public static function afficherAccueil(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil",
            "cheminCorpsVue" => "accueil.php",
            "message" => $message,
        ]);
    }

    public static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    private static function afficherVueGenerale(array $parametres = []): void
    {
        self::afficherVue('vueGenerale.php', $parametres);
    }

    public static function authentification(): void{
        self::afficherVueGenerale(["titre" => "Authentification", "cheminCorpsVue" => "utilisateur/authentification.php"]);
    }

    public static function afficherErreur(string $messageErreur = ""): void
    {
        self::afficherVueGenerale(["titre" => "Erreur", "cheminCorpsVue" => "erreurGenerale.php", 'messageErreur' => $messageErreur]);
    }

    public static function verifierAuthentification(): void
    {
        $loginUtilisateur = $_GET['login'];
        $mdpUtilisateur = $_GET['mdp'];
        $controleur = UtilisateurRepository::recupererUtilisateurParLoginEtMdp($loginUtilisateur,$mdpUtilisateur);
        if ($controleur == null) {
            self::authentification();
        }
        else{
            self::afficherListe();
            //self::seConnecterEnTantQue($controleur);
        }
    }

    public static function afficherListe(String $message = "") : void {
        $etudiants = (new EtudiantRepository())->recuperer();
        self::afficherVue("vueGenerale.php", [
            "etudiants" => $etudiants,
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "message" => $message,
        ]);
    }

    public static function seConnecterEnTantQue(String $controleur){
        self::afficherVueGenerale(["titre" => "Connecté en tant que $controleur", "cheminCorpsVue" => "liste.php", 'controleur' => $controleur]);
    }

    public static function afficherFormulaireCreation(String $message = ""): void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Formulaire de creation",
            "cheminCorpsVue" => "formulaireCreation.php",
            "message" => $message,
        ]);
    }

    public static function creerDepuisFormulaire(): void
    {
        $u = self::construireDepuisFormulaire($_GET);
        if(!(new EtudiantRepository())->ajouter($u))
            $message = "L'étudiant n'as pas pu être créé";

        $etudiants = (new EtudiantRepository())->recuperer();
        self::afficherVue("vueGenerale.php", [
            "etudiants" => $etudiants,
            "titre" => "Liste des utilisateurs",
            "cheminCorpsVue" => "liste.php",
            "message" => $message ?? "Étudiant créé avec succés",
        ]);
    }

    private static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Etudiant
    {
        return new Etudiant($_GET['loginEtudiant'], $_GET['mdpEtudiant'], $_GET['numEtudiant'], $_GET['nomEtudiant'], $_GET['prenomEtudiant'], $_GET['mailEtudiant']);
    }
}
?>
