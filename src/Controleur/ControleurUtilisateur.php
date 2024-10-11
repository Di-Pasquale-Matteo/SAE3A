<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\HTTP\Session;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

abstract class ControleurUtilisateur
{
    private static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        $classeControleur = self::nomClasseControleur(ConnexionUtilisateur::getTypeUtilisateurConnecte());
        $boutons_nav = $classeControleur::getBoutonsNav();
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

    public static function afficherErreur(string $messageErreur = ""): void
    {
        self::afficherVueGenerale(["titre" => "Erreur", "cheminCorpsVue" => "erreurGenerale.php", 'messageErreur' => $messageErreur]);
    }

    public static function verifierAuthentification(): void
    {
        $loginUtilisateur = $_GET['login'];
        $mdpUtilisateur = $_GET['mdp'];
        $controleur = UtilisateurRepository::recupererTypeUtilisateurParLoginEtMdp($loginUtilisateur,$mdpUtilisateur);
        if ($controleur == null) {
            self::authentification();
        }
        else {
            ConnexionUtilisateur::connecter($loginUtilisateur, $controleur);
            if ($controleur == 'etudiant') {
                ControleurEtudiant::afficherNotes($loginUtilisateur);
            } else {
                self::afficherListe();
            }
        }
    }

    public static function afficherListe() : void {
        $etudiants = (new EtudiantRepository())->recuperer();
        self::afficherVueGenerale([
            "etudiants" => $etudiants,
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php"
        ]);
    }

    public static function afficherFormulaireCreationCompte(): void
    {
        self::afficherVueGenerale(["titre"=>"Demande de création de compte","cheminCorpsVue" => "ecole/formulaireCreationEcole.php"]);
    }

    private static function nomClasseControleur(String $nomControleur) {
        return 'App\Jicursum\Controleur\\Controleur' . ucfirst($nomControleur);
    }

   public static function getNomControleur(): String
   {
       return 'utilisateur';
   }

   public static function getBoutonsNav(): array
   {
       $boutons_nav = array(
           "Se connecter" => "authentification",
           "Crée un compte" => "afficherFormulaireCreationCompte"
       );
       return $boutons_nav;
   }


}
?>