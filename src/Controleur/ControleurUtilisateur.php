<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\JiCursum\Modele\Repository\EtudiantRepository;

class ControleurUtilisateur
{
    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . '/../vue/' . $cheminVue; // Charge la vue
    }

    private static function afficherVueGenerale(array $parametres = []): void
    {
        self::afficherVue("vueGenerale.php", $parametres);
    }


    public static function afficherNotes() : void {
        if (isset($_GET["etudiant"])) {
            $etudiant = EtudiantRepository::recupererEtudiantParLogin($_GET["etudiant"]);
            if ($etudiant != null) {
                self::afficherVueGenerale(["cheminCorpsVue" => "utilisateur/vueProfilEtudiant.php", "etudiant" => $etudiant,
                    "titre" => "JiCursum - Profil de " . $etudiant->getPrenom() . " " . $etudiant->getNom()]);
            }
        }
    }
}
?>
