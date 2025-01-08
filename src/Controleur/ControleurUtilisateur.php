<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Exceptions\AlreadyTakenException;
use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Exceptions\IncorrectInformationException;
use App\Jicursum\Exceptions\MailException;
use App\Jicursum\Exceptions\MissingInformationException;
use App\Jicursum\Exceptions\NotConnectedException;
use App\Jicursum\Exceptions\UnallowedException;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\MotDePasse;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteAccessibleEcole;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteAvecParcours;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteRecherche;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteTriee;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteTrieeParAgregation;
use App\Jicursum\Modele\ListeEtudianteFactory\ListeEtudianteTrieeParAvis;
use App\Jicursum\Modele\Repository\AdministrateurRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use App\Jicursum\Service\PdfGenerator;
use JetBrains\PhpStorm\NoReturn;

abstract class ControleurUtilisateur
{
    public static function afficherVueParDefaut(): void
    {
        self::authentification();
    }

    protected static function getNomControleur(): string
    {
        return 'utilisateur';
    }

    protected static function getBoutonsNav(): array
    {
        return [
            "Se connecter" => "authentification",
            "Crée un compte" => "afficherFormulaireCreationCompte"
        ];
    }

    public static function afficherVueGenerale(array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        /** @var ControleurUtilisateur $classeControleur */
        $classeControleur = self::nomClasseControleur(ConnexionUtilisateur::getTypeUtilisateurConnecte());
        $boutons_nav = $classeControleur::getBoutonsNav();
        $messagesFlash = MessageFlash::lireTousMessages();
        require_once __DIR__ . "/../vue/vueGenerale.php"; // Charge la vue
    }

    public static function deconnexion(): void {
        ConnexionUtilisateur::deconnecter();
        self::authentification();
    }

    public static function authentification(): void{
        self::afficherVueGenerale(["titre" => "Authentification", "cheminCorpsVue" => "utilisateur/authentification.php"]);
    }

    /**
     * @throws NotConnectedException
     */
    public static function personneConnecte(): void{
        if (!ConnexionUtilisateur::estConnecte()){
            throw new NotConnectedException();
        }
    }

    public static function verifierAuthentification(): void
    {
        try {
            if (!isset($_REQUEST["login"]) || !isset($_REQUEST["mdp"]))
                throw new MissingInformationException("Login et/ou mot de passe manquant");

            $loginUtilisateur = $_REQUEST['login'];
            $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($loginUtilisateur);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($type) . 'Repository';
            $utilisateur = (new $nomClasseRepository())->recupererParClePrimaire($loginUtilisateur); // Fabrique ?
            /** @var Utilisateur $utilisateur */
            if(!MotDePasse::verifier($_REQUEST['mdp'],$utilisateur->getMdp()))
                throw new IncorrectInformationException("Login et/ou mot de passe incorrect");

            ConnexionUtilisateur::connecter($loginUtilisateur, $type);
        } catch (MissingInformationException|IdNotFoundException|IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        }
        /** @var ControleurUtilisateur $controleurType */
        $controleurType = 'App\Jicursum\Controleur\Controleur' . ucfirst($type);
        if ($type == 'ecole'){
            /** @var ControleurEcole $controleurType */
            $controleurType::preparerAutorisationsAccesCompteEtudiants();
        }
        $controleurType::afficherVueParDefaut();
    }

    public static function validerEmail(): void
    {
        try {
            if (!isset($_REQUEST["login"]) || !isset($_REQUEST["nonce"]))
                throw new MissingInformationException("Informations manquantes dans le lien de validation d'Email.");

            $login = $_REQUEST["login"];
            $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            if ($type == "compteEnAttente") $type = "ecole"; // à corriger car écrit en dur
            Email::traiterEmailValidation($login, $_REQUEST["nonce"]);
            ConnexionUtilisateur::connecter($login, $type);
            MessageFlash::ajouter("success", "email valider avec succes");
            self::afficherVueParDefaut();
        } catch (MissingInformationException
        |DatabaseException
        |IdNotFoundException
        |IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::afficherVueParDefaut();
        }
    }

    public static function afficherListe() : void {
        try {
            self::personneConnecte();
            $typeUtilisateur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            if ($typeUtilisateur == 'etudiant')
                throw new UnallowedException("Vous n'avez pas accès à la liste étudiante");


            $numeroPage = $_REQUEST["numeroPage"] ?? 1;
            $recherche = $_REQUEST['recherche'] ?? '';
            $nbEtudiantPage = 20; // à mettre en variable de session

            $listeFactory = new ListeEtudianteRecherche($numeroPage, $nbEtudiantPage, $recherche);
            if (isset($_REQUEST['filtreAccessible']) && $_REQUEST['filtreAccessible'] == 'true'){
                if ($typeUtilisateur == 'ecole'){
                    $listeFactory = new ListeEtudianteAccessibleEcole(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $listeFactory);
                }
            }
            if (isset($_REQUEST['filtreParcours'])){
                if ($typeUtilisateur == 'ecole'){
                    $decorateur = new ListeEtudianteAccessibleEcole(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $listeFactory);
                }
                else {
                    $decorateur = $listeFactory;
                }
                $listeFactory = new ListeEtudianteAvecParcours($decorateur);
            }
            if (isset($_REQUEST['filtrerAgregation'])){
                if ($typeUtilisateur == 'ecole'){
                    $decorateur = new ListeEtudianteAccessibleEcole(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $listeFactory);
                }
                else {
                    $decorateur = $listeFactory;
                }
                $listeFactory = new ListeEtudianteTrieeParAgregation($_REQUEST['filtrerAgregation'],$_REQUEST['TriCroissant'],$decorateur);
            }
            if (isset($_REQUEST['filtrerAvis'])){
                if ($typeUtilisateur == 'ecole'){
                    $decorateur = new ListeEtudianteAccessibleEcole(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $listeFactory);
                }
                else {
                    $decorateur = $listeFactory;
                }
                $listeFactory = new ListeEtudianteTrieeParAvis($_REQUEST['filtrerAvis'],$_REQUEST['TriCroissant'],$decorateur);
            }
            if (isset($_REQUEST['filtreTri'])){
                $listeFactory = new ListeEtudianteTriee($_REQUEST['filtreTri'], $_REQUEST['TriCroissant'], $listeFactory);
            }


        $etudiants =  $listeFactory->getListeEtudiante();
        $estDernierePage = $listeFactory->estDernierePage();

            $nomsColonnes = ['colonne-prenom', 'colonne-nom', "colonne-num-etudiant", "colonne-parcours", "colonne-mail", "colonne-profil"]; // vraiment pas possible de faire mieux?
            $numsDeChaqueAgregations = empty($etudiants) ? [] : array_values($etudiants)[0]->getTabAgregationEtudiant();
            foreach ($numsDeChaqueAgregations as $tabAgregEtudiant) { // gérer le cas de liste vite
                $nomsColonnes[] = "colonne-agreg-" . $tabAgregEtudiant->getNumeroAgregation();
            }
            $nomsDeChaquePoursuite = UtilisateurRepository::recupererNomsPoursuitesEtude();
            $colonnesPoursuites = [];
            foreach($nomsDeChaquePoursuite as $nomPoursuite){
                $nomsColonnes[] = "colonne-poursuite-" . str_replace(' ', '-', $nomPoursuite[0]);
                $colonnesPoursuites[] = $nomPoursuite[0];
            }
            $colonneAffiche = [];
            foreach ($nomsColonnes as $colonne) {
                if (ConnexionUtilisateur::aColonneAffiche() && isset(ConnexionUtilisateur::getColonneAffiche()[$colonne])) {
                    $colonneAffiche[$colonne] = ConnexionUtilisateur::getColonneAffiche()[$colonne];
                } else {
                    $colonneAffiche[$colonne] = true;
                }
            }
            $avisEtudiants = [];
            foreach ($etudiants as $donneesEtudiant) {
                $etu = $donneesEtudiant->getEtudiant();
                $avisEtudiants[$etu->getLogin()] = EtudiantRepository::recupererPoursuitesEtudes($etu);
            }
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
            self::redirectionVersActionURL("afficherNotes", "utilisateur");
        }
        self::afficherVueGenerale([
            "etudiants" => $etudiants,
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "numeroPage" => $numeroPage,
            "pagePrecedente" => $numeroPage>1,
            "pageSuivante" => !$estDernierePage,
            "colonneAffiche" =>$colonneAffiche,
            "colonnesPoursuites" => $colonnesPoursuites,
            "avisEtudiants" => $avisEtudiants,
        ]);
    }

    public static function afficherFormulaireCreationCompte(): void
    {
        self::afficherVueGenerale(["titre"=>"Demande de création de compte","cheminCorpsVue" => "ecole/formulaireCreationEcole.php"]);
    }

    private static function nomClasseControleur(String $nomControleur): string {
        return 'App\Jicursum\Controleur\\Controleur' . ucfirst($nomControleur);
    }

    public static function seConnecterEnTantQue(String $controleur): void {
        self::afficherVueGenerale(["titre" => "Connecté en tant que $controleur", "cheminCorpsVue" => "liste.php", 'controleur' => $controleur]);
    }

    public static function afficherNotes(): void{
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['loginEtudiant'])) {
                if (ConnexionUtilisateur::getTypeUtilisateurConnecte() != 'etudiant')
                    throw new MissingInformationException("Le login de l'étudiant n'as pas été transmit.");
                else
                    $loginEtudiant = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            } else
                $loginEtudiant = $_REQUEST['loginEtudiant'];
            /** @var Etudiant $etudiant */
            $etudiant = (new EtudiantRepository())->recupererParClePrimaire(($loginEtudiant));
            $moyennes = EtudiantRepository::recupererMoyennes($etudiant);
            /** @var Agregation[] $agregations */
            $agregations = AgregationRepository::getAgregationsAccessible();
            $notesAgregations = [];
            foreach ($agregations as $agregation) {
                $numAgregation = $agregation->getNumero();
                $notesAgregations[$numAgregation] = AgregationRepository::recupererNoteAgregation($numAgregation, $loginEtudiant);
            }
            $avisPoursuitesEtudes = EtudiantRepository::recupererPoursuitesEtudes($etudiant);
            $avisPossibles = UtilisateurRepository::recupererAvisPossibles();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (MissingInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut", ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }
        self::afficherVueGenerale(["cheminCorpsVue"=>"utilisateur/vueProfilEtudiant.php",
            "etudiant"=>$etudiant,
            "moyennes"=>$moyennes,
            "agregations"=>$agregations,
            "notesAgregations"=>$notesAgregations,
            "avisPoursuitesEtudes"=>$avisPoursuitesEtudes,
            "avisPossibles"=>$avisPossibles,
            "titre"=>"Profil de " . $etudiant->getPrenomEtudiant(). " ". $etudiant->getNomEtudiant()]);
    }

    #[NoReturn]
    public static function redirectionVersActionURL(String $action, String $controleur): void
    {
        header("Location: ".ConfigurationSite::getURLAbsolue()."?action=$action&controleur=$controleur");
        exit();
    }

    public static function ajouterAgregation():void
    {
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");;

            $auteur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            AgregationRepository::creerAgregation(
                new Agregation($_REQUEST['numAgregation'], $_REQUEST['nomAgregation'] ?? null, $auteur)
            );
            MessageFlash::ajouter("success", "Agrégation créée");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (MissingInformationException|IdNotFoundException|DatabaseException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        } catch (AlreadyTakenException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
        }

        self::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    #[NoReturn]
    public static function supprimerAgregation():void
    {
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");

            AgregationRepository::supprimerAgregation($_REQUEST['numAgregation']);
            MessageFlash::ajouter("success", "Agrégation supprimée");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (MissingInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }
        self::redirectionVersActionURL("afficherListeAgregation","administrateur");
    }

    public static function ajouterRegroupementAgregation(): void
    {
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");
            if (!isset($_REQUEST['numRegroupement']))
                throw new MissingInformationException("Pas de numéro de regroupement transmis");
            if (!isset($_REQUEST['coefficient']))
                throw new MissingInformationException("Pas de numéro de coefficient transmis");

            AgregationRepository::ajouterRegroupementAgregation($_REQUEST['numAgregation'], $_REQUEST['numRegroupement'], $_REQUEST['coefficient']);
            MessageFlash::ajouter("success", "Le Regroupement a été ajouté à l'agrégation.");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (MissingInformationException|IdNotFoundException|DatabaseException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }

        $numeroAgregationURL = urlencode($_REQUEST['numAgregation']);
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    public static function supprimerRegroupementAgregation():void
    {
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");
            if (!isset($_REQUEST['numRegroupement']))
                throw new MissingInformationException("Pas de numéro de regroupement transmis");

            AgregationRepository::supprimerRegroupementAgregation($_REQUEST['numAgregation'], $_REQUEST['numRegroupement']);
            MessageFlash::ajouter("success", "Le Regroupement a été supprimé de l'agrégation.");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (DatabaseException|MissingInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }

        $numeroAgregationURL = urlencode($_REQUEST['numAgregation']);
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }


    public static function afficherListeAgregation():void{
        try {
            self::personneConnecte();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        }

        $agregations = AgregationRepository::getAgregationsAccessible();
        self::afficherVueGenerale([
            "agregations" => $agregations,
            "titre" => "Liste d'agrégations",
            "cheminCorpsVue" => "utilisateur/listeAgregations.php"
        ]);
    }

    public static function afficherContenuAgregation():void{
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");

            $numAgregation = $_REQUEST['numAgregation'];
            $agregation = (new AgregationRepository)->recupererAgregation($numAgregation);

            $loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $loginAuteur = $agregation->getLoginAuteur();
            if ($loginAuteur != $loginConnecte &&
                (ConnexionUtilisateur::getTypeUtilisateurConnecte() != "administrateur" ||
                    UtilisateurRepository::recupererTypeUtilisateurParLogin($loginAuteur) != "administrateur")) {
                throw new UnallowedException("Vous n'avez pas les droits pour afficher cette agrégation");
            }
            $regroupements = AgregationRepository::recuperRegroupementsAgregation($numAgregation);
            $regroupementsPossibleAjouter = AgregationRepository::recupererRegroupementPossibleAjouter($numAgregation);
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (DatabaseException|MissingInformationException|UnallowedException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            ControleurUtilisateur::redirectionVersActionURL("afficherListeAgregation", "administrateur");
        }

        self::afficherVueGenerale([
            "agregation" => $agregation,
            "regroupements" => $regroupements,
            "regroupementsPossibleAjouter" => $regroupementsPossibleAjouter,
            "titre" => $agregation->getNumero(),
            "cheminCorpsVue" => "utilisateur/detailAgregation.php"
        ]);
    }

    public static function updateColonneAffiche():void{
        // Lire les données JSON envoyées par JavaScript
        $colonneAffiche = json_decode(file_get_contents('php://input'), true);
        $_SESSION['colonneAffiche'] = $colonneAffiche;
    }

    public static function afficherFormulaireModificationMdp():void{
        try {
            self::personneConnecte();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        }

        self::afficherVueGenerale([
            "titre" => "Modifier le mot de passe",
            "login" => ConnexionUtilisateur::getLoginUtilisateurConnecte(),
            "cheminCorpsVue" => "utilisateur/formulaireModificationMdp.php",
        ]);
    }

    #[NoReturn]
    public static function modifierMotDePasse(): void
    {
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['mdpAncien']) || !isset($_REQUEST['mdpNouveau']) || !isset($_REQUEST['mdpDouble']))
                throw new MissingInformationException("Manque d'information");
            if ($_REQUEST['mdpNouveau'] != $_REQUEST['mdpDouble'])
                throw new IncorrectInformationException("Les mots de passe ne correspondent pas");
            if ($_REQUEST['mdpAncien'] == $_REQUEST['mdpNouveau'])
                throw new IncorrectInformationException("Le nouveau mot de passe ne peut pas être identique à l'ancien");

            $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
            $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
            if (!MotDePasse::verifier($_REQUEST['mdpAncien'], $utilisateur->getMdp()))
                throw new IncorrectInformationException("Ancien mot de passe incorrect");

            UtilisateurRepository::modifierMdp($utilisateur, MotDePasse::hacher($_REQUEST['mdpNouveau']));
            MessageFlash::ajouter("success", "Le mot de passe a été changé");
        } catch (NotConnectedException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (MissingInformationException|IncorrectInformationException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
            self::redirectionVersActionURL("afficherFormulaireModificationMdp", "utilisateur");
        }

        self::redirectionVersActionURL("afficherVueParDefaut", $typeUtilisateur);
    }

    public static function afficherFormulaireModificationEmail():void{
        try {
            self::personneConnecte();
            $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
            $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
            $adresseEmail = $utilisateur->getEmail();
        } catch (NotConnectedException|IncorrectInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        }

        self::afficherVueGenerale([
            "titre" => "Modifier l'adresse e-mail",
            "login" => $login,
            "adresseEmail" => $adresseEmail,
            "cheminCorpsVue" => "utilisateur/formulaireModificationEmail.php",
        ]);
    }

    #[NoReturn]
    public static function modifierEmail(): void
    {
        try {
            self::personneConnecte();
            if (!isset($_REQUEST['mdpAncien']) || !isset($_REQUEST['adresseEmail']))
                throw new MissingInformationException("Manque d'information");
            $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
            $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
            if (!MotDePasse::verifier($_REQUEST['mdpAncien'], $utilisateur->getMdp()))
                throw new IncorrectInformationException("Mot de passe incorrect");

            $ancienEmail = $utilisateur->getEmail();
            $nouveauEmail = $_REQUEST['adresseEmail'];
            if ($ancienEmail == $nouveauEmail)
                throw new IncorrectInformationException("La nouvelle adresse e-mail ne peut pas être identique à l'ancienne");

            UtilisateurRepository::modifierEmail($utilisateur, $nouveauEmail);
            $utilisateur->getEmailAValider();
            $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
            Email::envoiEmailValidation($utilisateur);

            MessageFlash::ajouter("success", "Un lien de validation a été envoyé à la nouvelle adresse mail");
        } catch (NotConnectedException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::authentification();
        } catch (MissingInformationException|MailException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherFormulaireModificationEmail", "utilisateur");
        } catch (IncorrectInformationException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
            self::redirectionVersActionURL("afficherFormulaireModificationEmail", "utilisateur");
        }

        self::redirectionVersActionURL("afficherVueParDefaut", $typeUtilisateur);
    }

    public static function afficherCGU():void {
        self::afficherVueGenerale(["titre" => "Conditions d'utilisation", "cheminCorpsVue" => "utilisateur/CGU.php"]);
    }

    public static function afficherFormulaireDemandeMdp():void{
        self::afficherVueGenerale([
            "titre" => "Mot de passe oublié",
            "cheminCorpsVue" => "utilisateur/formulaireDemandeMdp.php",
        ]);
    }

    public static function envoieMailOublieMdp():void{
        try {
            if (!isset($_REQUEST['login'])){
                throw new MissingInformationException("Manque d'information");
            }
            $login = $_REQUEST['login'];
            $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
            $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
            Email::envoyerMailOublieMdp($utilisateur);
        } catch (MissingInformationException|IncorrectInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherFormulaireDemandeMdp", "utilisateur");
        } catch (MailException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::afficherVueParDefaut();
        }
        MessageFlash::ajouter("success", "Le mail à été envoyé");
        self::afficherVueParDefaut();
    }

    public static function afficherFormulaireOublieMdp():void{
        try {
            if (!isset($_REQUEST['login'])){
                throw new MissingInformationException("Manque d'information");
            }
            $login = $_REQUEST['login'];
            $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
            (new $nomClasseRepository)->recupererParClePrimaire($login);
        } catch (MissingInformationException|IncorrectInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::afficherVueParDefaut();
        }
        self::afficherVueGenerale([
            "titre" => "Mot de passe oublié",
            "login" => $login,
            "cheminCorpsVue" => "utilisateur/formulaireOublieMdp.php",
        ]);
    }

    public static function mdpOublie():void{
        try {
            if (!isset($_REQUEST['login']))
                throw new MissingInformationException("Manque d'information");
            $login = $_REQUEST['login'];
            if (!isset($_REQUEST['mdpNouveau']) || !isset($_REQUEST['mdpDouble'])){
                throw new MissingInformationException("Manque d'information",1);
            }
            if ($_REQUEST['mdpNouveau'] != $_REQUEST['mdpDouble'])
                throw new IncorrectInformationException("Les mots de passe ne correspondent pas",2);
            $typeUtilisateur = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomClasseRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';
            $utilisateur = (new $nomClasseRepository)->recupererParClePrimaire($login);
            UtilisateurRepository::modifierMdp($utilisateur, MotDePasse::hacher($_REQUEST['mdpNouveau']));
            MessageFlash::ajouter("success", "Le mot de passe à été changé");
        } catch (MissingInformationException|IncorrectInformationException|IdNotFoundException $e) {
            if ($e->getCode() == 1) {
                MessageFlash::ajouter("warning", $e->getMessage());
                self::redirectionVersActionURL("afficherFormulaireOublieMdp&login=" . $login, "utilisateur");
            }
            if ($e->getCode() == 2){
                MessageFlash::ajouter("info", $e->getMessage());
                self::redirectionVersActionURL("afficherFormulaireOublieMdp&login=" . $login, "utilisateur");
            }
            else {
                MessageFlash::ajouter("warning", $e->getMessage());
                self::afficherVueParDefaut();
            }
        }

        self::afficherVueParDefaut();
    }

    public static function genererPdf(): void
    {
        try {
            self::personneConnecte();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        }
        $loginEtudiant = $_REQUEST['loginEtudiant'];
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginEtudiant);
        $data = EtudiantRepository::recupererInfosPdf($etudiant);
        $data['cheminImage1'] = 'data:image/png;base64,' . base64_encode(file_get_contents(__DIR__ . '/../../ressources/images/logo_dep_iut.png'));
        $data['cheminImage2'] = 'data:image/png;base64,' . base64_encode(file_get_contents(__DIR__ . '/../../ressources/images/Logo-IUT-UM-color.png'));
        PdfGenerator::genererPdf($data);
    }
}
