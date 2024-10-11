<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;

class ControleurAdministrateur extends ControleurUtilisateur
{
    public static function afficherDemandesCreations() : void {
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVue('vueGenerale.php',["ecoles"=>$ecoles,"titre"=>"Liste des demandes","cheminCorpsVue"=>"administrateur/demandesCreation.php"]);
    }

    public static function afficherGestionDemandeCreation() : void {
        if (!isset($_GET['login'])) {
            self::afficherVue('vueGenerale.php',["titre"=>"Erreur de login","cheminCorpsVue" => "erreurGenerale.php"]);
        }
        else{
            $login = $_GET['login'];
            $compteAttente = EcoleRepository::recupererDemandesEcoleParLogin($login);
            if ($compteAttente != NULL) {
                self::afficherVueGenerale(["compteAttente" => $compteAttente, "titre"=>"Gestion des demandes de création", "cheminCorpsVue" => "administrateur/gestionDemandeCreation.php"]);
            }
            else{
                self::afficherErreur("Pas de demande de création de compte avec le login : " . htmlspecialchars($login));
            }
        }
    }

    public static function accepterDemande() : void {
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($_GET['login']);
        EcoleRepository::accepterDemande($ecole);
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVueGenerale(["ecoles"=>$ecoles,"compteAttente"=>$ecole,"titre"=>"Liste des demandes","cheminCorpsVue" => "administrateur/demandeCreationAcceptee.php"]);
    }

    public static function refuserDemande() : void {
        $ecole = EcoleRepository::recupererDemandesEcoleParLogin($_GET['login']);
        EcoleRepository::refuserDemande($ecole);
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        self::afficherVueGenerale(["ecoles"=>$ecoles,"compteAttente"=>$ecole,"titre"=>"Liste des demandes","cheminCorpsVue" => "administrateur/demandeCreationRefusee.php"]);
    }

    public static function afficherAvis(): void{
        $etudiant=(new EtudiantRepository())->recupererParClePrimaire($_GET['loginEtudiant']);
        $envisage=(new EtudiantRepository())->recupererPoursuitesEtudes($etudiant);
        $poursuiteEtude=$envisage[0];
        $avis=$envisage[1];
        ControleurAdministrateur::afficherVue('vueGenerale.php',["etudiant"=>$etudiant,"poursuitesEtude"=>$poursuiteEtude,"avis"=>$avis,"titre"=>"Avis des poursuites d'étude","cheminCorpsVue"=>"administrateur/listeAvis.php"]);
    }

    public static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }
}
?>
