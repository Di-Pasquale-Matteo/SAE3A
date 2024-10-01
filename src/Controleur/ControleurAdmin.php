<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\UtilisateurRepository\Repository\EcoleRepository;
use App\Jicursum\Modele\UtilisateurRepository\Repository\ProfesseurRepository;

class ControleurAdmin
{
    public static function afficherDemandesCreations() : void {
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        $professeurs = ProfesseurRepository::recupererDemandesProfesseurs();
        self::afficherVue('vueGenerale.php',["ecoles"=>$ecoles,"professeurs"=>$professeurs,"titre"=>"Liste des demandes","cheminCorpsVue"=>"admin/vueDemandesCreation.php"]);
    }

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }
}
?>
