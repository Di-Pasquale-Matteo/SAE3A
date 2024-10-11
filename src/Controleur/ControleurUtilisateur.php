<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use Shuchkin\SimpleXLSX;

abstract class ControleurUtilisateur
{


    private static function afficherVue(string $cheminVue, array $parametres = [], $controleur = 'utilisateur'): void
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
        self::afficherVueGenerale([
            "titre" => "Erreur",
            "cheminCorpsVue" => "erreurGenerale.php",
            'messageErreur' => $messageErreur],$controleur);
    }

    public static function verifierAuthentification(): void
    {
        $loginUtilisateur = $_GET['login'];
        $mdpUtilisateur = $_GET['mdp'];
        $controleur = UtilisateurRepository::recupererTypeUtilisateurParLoginEtMdp($loginUtilisateur,$mdpUtilisateur);
        echo $controleur;
        if ($controleur == null) {
            self::authentification();
        }
        else if($controleur == 'etudiant') {
            echo'test';
            self::afficherNotes();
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

    function debugQuery($sql, $params) {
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
        if (isset($_GET['login'])) {
            $etudiant=EtudiantRepository::recupererEtudiantParLogin($_GET['login']);
            if ($etudiant != null) {
                $envisage=(new EtudiantRepository())->recupererPoursuitesEtudes($etudiant);
                $poursuitesEtude=$envisage[0];
                $avis=$envisage[1];
                self::afficherVueGenerale(["cheminCorpsVue"=>"utilisateur/vueProfilEtudiant.php",
                    "etudiant"=>$etudiant,
                    "poursuitesEtude"=>$poursuitesEtude,
                    "avis"=>$avis,
                    "titre"=>"JiCursum - Profil de " . $etudiant->getPrenomEtudiant(). " ". $etudiant->getNomEtudiant()]);
            }
        }
    }
}
?>