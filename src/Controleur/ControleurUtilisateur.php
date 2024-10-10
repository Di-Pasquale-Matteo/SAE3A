<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

class ControleurUtilisateur
{
    public static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    public static function afficherAccueil(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil",
            "cheminCorpsVue" => "accueil.php",
            "message" => $message,
        ]);
    }


    public static function afficherVueGenerale(array $parametres = []): void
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
            self::afficherListe();
            //self::seConnecterEnTantQue($controleur);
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

    public static function afficherNotes() : void {
        if (isset($_GET["etudiantLogin"])) {
            $etudiant = EtudiantRepository::recupererEtudiantParLogin($_GET["etudiantLogin"]);
            if ($etudiant != null) {
                $envisage=(new EtudiantRepository())->recupererPoursuitesEtudes($etudiant);
                $poursuitesEtude=$envisage[0];
                $avis=$envisage[1];
                self::afficherVueGenerale(["cheminCorpsVue" => "utilisateur/vueProfilEtudiant.php",
                    "etudiant" => $etudiant,
                    "poursuitesEtude" => $poursuitesEtude,
                    "avis" => $avis,
                    "titre" => "JiCursum - Profil de " . $etudiant->getPrenomEtudiant() . " " . $etudiant->getNomEtudiant()]);
            }
            else {
                self::afficherErreur("etudiant non trouvé");
            }
        }
        else {
            self::afficherErreur();
        }
    }
}
?>
