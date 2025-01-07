<?php
namespace App\Jicursum\Controleur;

use App\Jicursum\Exceptions\AlreadyTakenException;
use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\FileImportException;
use App\Jicursum\Exceptions\FileProcessingException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Exceptions\IncorrectInformationException;
use App\Jicursum\Exceptions\InsertionException;
use App\Jicursum\Exceptions\MailException;
use App\Jicursum\Exceptions\MissingInformationException;
use App\Jicursum\Exceptions\NotConnectedException;
use App\Jicursum\Exceptions\UnallowedException;
use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Administrateur;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Professeur;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\AdministrateurRepository;
use App\Jicursum\Modele\Repository\ProfesseurRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use JetBrains\PhpStorm\NoReturn;

class ControleurAdministrateur extends ControleurUtilisateur
{

    /**
     * @throws UnallowedException
     */
    private static function estPasAdministrateur(): void {
        if (ConnexionUtilisateur::getTypeUtilisateurConnecte() != "administrateur"){
            throw new UnallowedException("Vous n'êtes pas un administrateur");
        }
    }

    public static function afficherVueParDefaut(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        self::afficherListe();
    }

    public static function getNomControleur(): string
    {
        return 'administrateur';
    }

    public static function getBoutonsNav(): array
    {
        return [
            "Listes" => [
                "Liste des étudiants" => "afficherListe",
                "Liste des agrégations" => "afficherListeAgregation",
                "Liste des poursuites d'études" => "afficherListePoursuiteEtude",
                "Gestion des Utilisateurs" => "afficherGestionUtilisateurs",
            ],
            "Importer des notes" => "afficherImporterNotes",
            "Demandes de création de compte" => "afficherDemandesCreations",
        ];
    }

    public static function afficherImporterNotes() : void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        self::afficherVueGenerale([
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php"
        ]);
    }

    public static function importerFichierNotes(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            // Initialisation du fichier de progression
            self::initialiserProgression();
            $filePath = AdministrateurRepository::importerFichierNotes();
            $donneesAInserer = AdministrateurRepository::traiterExcel($filePath);
            // Suppression du fichier temporaire
            unlink($filePath);
            $nbNotesInserees = AdministrateurRepository::insererDansBaseDeDonnees($donneesAInserer);

            MessageFlash::ajouter("success", "Insertion réussie | $nbNotesInserees notes insérées.");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (FileImportException|FileProcessingException|InsertionException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }

        self::redirectionVersActionURL("afficherImporterNotes", "administrateur");
    }

    public static function initialiserProgression(): void
    {
        file_put_contents(__DIR__ . '/../../temp/progress.txt', json_encode(['total' => 1, 'current' => 0]));
    }

    public static function afficherDemandesCreations() : void {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

        $ecoles = (new EcoleRepository())->recupererDemandesEcoles();
        self::afficherVueGenerale([
            "ecoles" => $ecoles,
            "titre" => "Liste des demandes",
            "cheminCorpsVue" => "administrateur/demandesCreation.php"
        ]);
    }

    #[NoReturn]
    public static function accepterDemande(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }
        self::gererDemandeEcole(true);
    }

    #[NoReturn]
    public static function refuserDemande(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }
        self::gererDemandeEcole(false);
    }

    #[NoReturn]
    private static function gererDemandeEcole(bool $estAcceptee): void {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['login']))
                throw new MissingInformationException("Login école manquant");

            $loginHTML = htmlspecialchars($_REQUEST['login']);
            $ecole = (new EcoleRepository())->recupererDemandesEcoleParLogin($_REQUEST['login']);

            if($ecole == NULL)
                throw new IdNotFoundException("L'école n'as pas été trouvée dans la BDD.");

            if ($estAcceptee)
                EcoleRepository::accepterDemande($ecole);
            else
                EcoleRepository::refuserDemande($ecole);
            Email::envoyerEmailDemandeCreationCompte($ecole,$estAcceptee);

            $resultat = $estAcceptee ? 'acceptée' : 'refusée';
            MessageFlash::ajouter("success", "La demande de l'école " . htmlspecialchars($loginHTML) . " a bien été $resultat !");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException|IdNotFoundException|MailException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }

        self::redirectionVersActionURL('afficherDemandesCreations','administrateur');
    }

    public static function afficherGestionUtilisateurs() : void {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            $typeUtilisateur = $_REQUEST['typeUtilisateur'] ?? "etudiant";
            $typeACreer = $_REQUEST['typeACreer'] ?? "professeur";
            $nomRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($typeUtilisateur) . 'Repository';

            if (!class_exists($nomRepository))
                throw new IncorrectInformationException($typeUtilisateur . " n'est pas un type d'utilisateur valide.");

            $utilisateurs = ((new $nomRepository())->recuperer());
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (IncorrectInformationException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
            unset($_REQUEST['typeUtilisateur']);
            self::redirectionVersActionURL("afficherGestionUtilisateurs", "administrateur");
        }
        self::afficherVueGenerale([
            "titre" => "Gestion des Utilisateurs",
            "cheminCorpsVue" => "administrateur/gestionUtilisateurs.php",
            "utilisateurs" => $utilisateurs,
            "typeUtilisateur" => $typeUtilisateur,
            "typeACreer" => $typeACreer,
        ]);
    }

    #[NoReturn]
    public static function supprimerUtilisateur(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['login']))
                throw new MissingInformationException("Pas de login transmis.");

            $login = $_REQUEST['login'];
            $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            $nomRepository = 'App\Jicursum\Modele\Repository\\'.ucfirst($type).'Repository';
            /** @var AbstractRepository $nomRepository */
            (new $nomRepository())->supprimerParClePrimaire($login);
            MessageFlash::ajouter("success", ucfirst($type)." $login supprimé");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (IdNotFoundException|MissingInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut", $type);
        }
        self::redirectionVersActionURL("afficherGestionUtilisateurs","administrateur");
    }

    public static function ajouterUtilisateur(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['typeACreer']))
                throw new MissingInformationException("Type a créer non spécifié.");;

            $typeACreer = $_REQUEST['typeACreer'];
            $login = $_REQUEST['login'];
            $mdp = $_REQUEST['mdp'];
            $email = $_REQUEST['email'] ?? null;

            if ($typeACreer === 'administrateur') {
                $utilisateur = new Administrateur($login, $mdp, $email, "", "");
                $repository = new AdministrateurRepository();
            } elseif ($typeACreer === 'professeur') {
                $nom = $_REQUEST['nom'] ?? '';
                $prenom = $_REQUEST['prenom'] ?? '';
                $utilisateur = new Professeur($login, $mdp, $email, $nom, $prenom, "", "");
                $repository = new ProfesseurRepository();
            } else
                throw new IncorrectInformationException("Type $typeACreer invalide.");

            $repository->ajouter($utilisateur);
            MessageFlash::ajouter("success", ucfirst($typeACreer) . " $login a bien été créé.");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException|IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }
        self::redirectionVersActionURL("afficherGestionUtilisateurs", "administrateur");
    }

    public static function modifierAvisPoursuiteEtudes(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['loginEtudiant']))
                throw new MissingInformationException("Pas de login étudiant transmis");

            $loginEtudiant = $_REQUEST['loginEtudiant'];
            $i = 1;
            while (isset($_REQUEST["choix$i"])) {
                $choix = explode(":", $_REQUEST["choix$i"]);
                $i++;
                $poursuiteEtudes = $choix[0];
                $avis = $choix[1];
                AdministrateurRepository::modifierAvisPoursuiteEtudes($poursuiteEtudes, $loginEtudiant, $avis, 1);
            }

            MessageFlash::ajouter("success", "Avis modifiés");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException|DatabaseException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherListe", "utilisateur");
        }

        self::redirectionVersActionURL("afficherNotes&loginEtudiant=$loginEtudiant", "utilisateur");
    }

    public static function ajouterAgregation():void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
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
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException|IdNotFoundException|DatabaseException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        } catch (AlreadyTakenException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
        }

        self::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    public static function supprimerAgregation(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");

            AgregationRepository::supprimerAgregation($_REQUEST['numAgregation']);
            MessageFlash::ajouter("success", "Agrégation supprimée");
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        }
        self::redirectionVersActionURL("afficherListeAgregation", "administrateur");
    }

    public static function supprimerRegroupementAgregation():void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['numAgregation']))
                throw new MissingInformationException("Pas de numéro d'agrégation transmis");
            if (!isset($_REQUEST['numRegroupement']))
                throw new MissingInformationException("Pas de numéro de regroupement transmis");

            AgregationRepository::supprimerRegroupementAgregation($_REQUEST['numAgregation'], $_REQUEST['numRegroupement']);
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (DatabaseException|MissingInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherListeAgregation","administrateur");
        }

        $numeroAgregationURL = urlencode($_REQUEST['numAgregation']);
        ControleurUtilisateur::redirectionVersActionURL("afficherContenuAgregation&numAgregation=$numeroAgregationURL", "administrateur");
    }

    /**
     * Correspond à l'action du formulaire pour la page permettant de paramétrer l'avis automatique
     * des poursuites d'Études en fonctions des notes d'Agrégations des Étudiants.
     */
    #[NoReturn]
    public static function stockerParametresAvis(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            self::verifierParametrageComplet();

            $i = 1;
            $avisValeurs = [];
            while (isset($_REQUEST['labelAvis' . $i]) && isset($_REQUEST['valeurMin' . $i])) {
                $labelAvis = $_REQUEST['labelAvis' . $i];
                $valeurMin = $_REQUEST['valeurMin' . $i];
                self::verifierAvisValideUniqueEtExistant($valeurMin, $labelAvis, $avisValeurs);
                $avisValeurs[$labelAvis] = $valeurMin;
                $i++;
            }
            $labelAvis = $_REQUEST['labelAvisFin'];
            self::verifierAvisUniqueEtExistant($labelAvis);
            $avisValeurs[$labelAvis] = 0;

            AdministrateurRepository::stockerPlusieursParametresAvis($_REQUEST['poursuiteEtude'], $_REQUEST['numeroAgregation'], $avisValeurs);
            AdministrateurRepository::appliquerParametresAvis($_REQUEST['poursuiteEtude'], $_REQUEST['numeroAgregation']);

            MessageFlash::ajouter("success", count($avisValeurs) . " paramètres ont été affécté à la poursuite d'étude " . $_REQUEST['poursuiteEtude']);
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException|IdNotFoundException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
        } catch (IncorrectInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=" . $_REQUEST['poursuiteEtude'], "administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
        } catch (AlreadyTakenException $e) {
            MessageFlash::ajouter("info", $e->getMessage());
            self::redirectionVersActionURL("afficherFormulaireParametresAvis&poursuiteEtude=" . $_REQUEST['poursuiteEtude'], "administrateur"); // nom de l'action du controleur pour afficher le formulaire de parametre
        }
        self::redirectionVersActionURL("afficherListePoursuiteEtude", "administrateur"); // nom de l'action du controleur pour afficher la liste des poursuites d'étude
        //http://localhost/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=stockerParametresAvis&poursuiteEtude=Master%20en%20management&numeroAgregation=P2&labelAvis1=Favorable&valeurMin1=16.0
    }

    /**
     * @throws MissingInformationException
     */
    private static function verifierParametrageComplet(): void
    {
        if (!isset($_REQUEST['poursuiteEtude']) || !AdministrateurRepository::estPoursuite($_REQUEST['poursuiteEtude']))
            throw new MissingInformationException("Le nom de la poursuite d'étude est manquant ou n'existe pas");
        if (!isset($_REQUEST["numeroAgregation"]) || !AgregationRepository::estAgregation($_REQUEST['numeroAgregation']))
            throw new MissingInformationException("Le numéro de l'agrégation est manquant ou n'existe pas");
        if (!isset($_REQUEST['labelAvisFin']))
            throw new MissingInformationException("Il manque l'avis final");
    }

    /**
     * @throws IdNotFoundException|AlreadyTakenException
     */
    private static function verifierAvisUniqueEtExistant(string $labelAvis): void
    {
        if (!AdministrateurRepository::estAvis($labelAvis))
            throw new IdNotFoundException("L'avis $labelAvis n'existe pas");
        if (isset($avisValeurs[$labelAvis]))
            throw new AlreadyTakenException("L'avis $labelAvis est utilisé plusieurs fois");
    }

    /**
     * @throws IncorrectInformationException|IdNotFoundException|AlreadyTakenException
     */
    private static function verifierAvisValideUniqueEtExistant($valeurMin, string $labelAvis, array $avisValeurs): void
    {
        if (!is_numeric($valeurMin) || floatval($valeurMin) <= 0 || floatval($valeurMin) > 20)
            throw new IncorrectInformationException("La valeur $labelAvis n'est pas un nombre valide");
        if (in_array($valeurMin,$avisValeurs))
            throw new AlreadyTakenException("La valeur $valeurMin est utilisé plusieures fois");
        self::verifierAvisUniqueEtExistant($labelAvis);
    }

    public static function afficherListePoursuiteEtude():void{
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }
        $poursuitesEtudes = AdministrateurRepository::recupererNomsPoursuitesEtude();
        self::afficherVueGenerale([
            "titre"=>"Liste des poursuites d'étude",
            "cheminCorpsVue" => "administrateur/listePoursuitesEtude.php",
            "poursuitesEtude" => $poursuitesEtudes
        ]);
        //http://localhost/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=afficherListePoursuiteEtude
    }

    public static function afficherFormulaireParametresAvis(): void
    {
        try {
            self::personneConnecte();
            self::estPasAdministrateur();
            if (!isset($_REQUEST['poursuiteEtude']))
                throw new MissingInformationException("La poursuite d'étude est manquante");

            $agregationPoursuiteSelectionne = AdministrateurRepository::recupererPoursuiteEtudeParNom($_REQUEST['poursuiteEtude'])[0];
            $agregations = (new AgregationRepository())->recuperer();
            $avis = UtilisateurRepository::recupererAvisPossibles();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        } catch (MissingInformationException $e) {
            MessageFlash::ajouter("warning", $e->getMessage());
            self::redirectionVersActionURL("afficherListePoursuiteEtude", "administrateur");
        }
        self::afficherVueGenerale(["titre" => "Paramètre des avis",
            "cheminCorpsVue" => "administrateur/formulaireParametresAvis.php",
            "agregationPoursuiteSelectionne" => $agregationPoursuiteSelectionne,
            "agregations" => $agregations,
            "avis" => $avis,
            "poursuiteEtude" => $_REQUEST['poursuiteEtude']
        ]);
    }
}
