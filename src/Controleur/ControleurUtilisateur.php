<?php
namespace App\Jicursum\Controleur;
class ControleurUtilisateur
{
    private static function afficherVue(string $cheminVue, array $parametres = []): void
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
}
?>
