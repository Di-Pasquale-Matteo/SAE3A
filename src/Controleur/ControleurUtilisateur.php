<?php
namespace App\Jicursum\Controleur;

//use Shuchkin\SimpleXLSX;

use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use Shuchkin\SimpleXLSX;

class ControleurUtilisateur
{

    public static function afficherAccueil(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil",
            "cheminCorpsVue" => "accueil.php",
            "message" => $message,
        ]);
    }

    public static function afficherImporterNotes(String $message = "") : void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php",
            "message" => $message
        ]);
    }


    public static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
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

    function debugQuery($sql, $params) {
        echo "<p>$sql</p>\n";
        foreach ($params as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }
}