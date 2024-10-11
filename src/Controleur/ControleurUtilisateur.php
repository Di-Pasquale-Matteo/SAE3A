<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use Shuchkin\SimpleXLSX;

abstract class ControleurUtilisateur{


    private static function afficherVue(string $cheminVue, array $parametres = [], $controleur='utilisateur'): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        $classeControleur = self::nomClasseControleur($controleur);
        $boutons_nav = $classeControleur::getBoutonsNav();
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    public static function afficherAccueil(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil",
            "cheminCorpsVue" => "accueil.php",
            "message" => $message,
        ]);
    }

    public static function afficherVueGenerale(array $parametres = [], $controleur='utilisateur'): void
    {
        self::afficherVue('vueGenerale.php', $parametres, $controleur);
    }

    public static function authentification(): void{
        self::afficherVueGenerale(["titre" => "Authentification", "cheminCorpsVue" => "utilisateur/authentification.php"]);
    }

    public static function afficherErreur(string $messageErreur = "", $controleur='utilisateur'): void
    {
        self::afficherVueGenerale(["titre" => "Erreur", "cheminCorpsVue" => "erreurGenerale.php", 'messageErreur' => $messageErreur],$controleur);
    }

    public static function verifierAuthentification(): void
    {
        $loginUtilisateur = $_GET['login'];
        $mdpUtilisateur = $_GET['mdp'];
        $controleur = UtilisateurRepository::recupererTypeUtilisateurParLoginEtMdp($loginUtilisateur,$mdpUtilisateur);
        if ($controleur == null) {
            self::authentification();
        }
        else if($controleur == 'etudiant') {
            ControleurEtudiant::afficherNotes($loginUtilisateur);
        }
        else{
            self::afficherListe($controleur);
        }
    }

    public static function afficherImporterNotes(String $message = "") : void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php",
            "message" => $message
        ]);
    }

    public static function afficherErreur(string $messageErreur = ""): void
    {
        self::afficherVue("vueGenerale.php", [
            "messageErreur" => $messageErreur,
            "titre" => "Erreur",
            "cheminCorpsVue" => "erreur.php"
        ]);
    }

    public static function afficherListe(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "message" => $message,
        ]);
    }

    public static function afficherListe($controleur='utilisateur') : void {
        if ($controleur == 'utilisateur' && isset($_GET['controleur'])) {
            $controleur = $_GET['controleur'];
        }
        $etudiants = (new EtudiantRepository())->recuperer();
        self::afficherVueGenerale([
            "etudiants" => $etudiants,
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php"
        ], $controleur);
    }

    public static function afficherFormulaireCreationCompte(): void
    {
        self::afficherVueGenerale(["titre"=>"Demande de création de compte","cheminCorpsVue" => "ecole/formulaireCreationEcole.php"]);
    }

    private static function nomClasseControleur(String $nomControleur) {
        return 'App\Jicursum\Controleur\\Controleur' . ucfirst($nomControleur);
    }

   protected static function getNomControleur(): String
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

}
    function debugQuery($sql, $params) {
        foreach ($params as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }
}