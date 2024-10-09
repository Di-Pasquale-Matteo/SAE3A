<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole;
use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Professeur;
use App\Jicursum\Modele\UtilisateurRepository\Repository\CompteAttenteRepository;
use App\Jicursum\Modele\UtilisateurRepository\Repository\EcoleRepository;
use App\Jicursum\Modele\UtilisateurRepository\Repository\ProfesseurRepository;

class ControleurAdmin
{
    public static function afficherDemandesCreations() : void {
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        $professeurs = ProfesseurRepository::recupererDemandesProfesseurs();
        self::afficherVue('vueGenerale.php',["ecoles"=>$ecoles,"professeurs"=>$professeurs,"titre"=>"Liste des demandes","cheminCorpsVue"=>"admin/demandesCreation.php"]);
    }

    public static function afficherGestionDemandeCreation() : void {
        if (!isset($_GET['login'])) {
            self::afficherVue('vueGenerale.php',["titre"=>"Erreur de login","cheminCorpsVue" => "utilisateur/erreur.php"]);
        }
        else{
            $compteAttente = CompteAttenteRepository::recupererCompteAttenteParLogin($_GET['login']);
            if ($compteAttente != NULL) {
                self::afficherVue('vueGenerale.php', ["compteAttente" => $compteAttente, "titre"=>"Gestion des demandes de création", "cheminCorpsVue" => "admin/gestionDemandeCreation.php"]);
            }
            else{
                self::afficherVue('vueGenerale.php',["titre"=>"Erreur de login","cheminCorpsVue" => "utilisateur/erreur.php"]);
            }
        }
    }

    public static function accepterDemande() : void {
        $compteAttente = CompteAttenteRepository::recupererCompteAttenteParLogin($_GET['login']);
        if ($compteAttente->getType()=="Ecole") {
            $ecole = new Ecole($compteAttente->getLogin(),$compteAttente->getMdp());
            EcoleRepository::ajouterEcole($ecole);
            EcoleRepository::supprimerDemande($ecole);
        }
        else{
            $prof = new Professeur($compteAttente->getLogin(),$compteAttente->getMdp());
            ProfesseurRepository::ajouterProfesseur($prof);
            ProfesseurRepository::supprimerDemande($prof);
        }
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        $professeurs = ProfesseurRepository::recupererDemandesProfesseurs();
        self::afficherVue('vueGenerale.php',["ecoles"=>$ecoles,"professeurs"=>$professeurs,"compteAttente"=>$compteAttente,"titre"=>"Liste des demandes","cheminCorpsVue" => "admin/demandeCreationAcceptee.php"]);
    }

    public static function refuserDemande() : void {
        $compteAttente = CompteAttenteRepository::recupererCompteAttenteParLogin($_GET['login']);
        if ($compteAttente->getType()=="Ecole") {
            $ecole = new Ecole($compteAttente->getLogin(),$compteAttente->getMdp());
            EcoleRepository::supprimerDemande($ecole);
        }
        else{
            $prof = new Professeur($compteAttente->getLogin(),$compteAttente->getMdp());
            ProfesseurRepository::supprimerDemande($prof);
        }
        $ecoles = EcoleRepository::recupererDemandesEcoles();
        $professeurs = ProfesseurRepository::recupererDemandesProfesseurs();
        self::afficherVue('vueGenerale.php',["ecoles"=>$ecoles,"professeurs"=>$professeurs,"compteAttente"=>$compteAttente,"titre"=>"Liste des demandes","cheminCorpsVue" => "admin/demandeCreationRefusee.php"]);
    }

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }
}
?>
