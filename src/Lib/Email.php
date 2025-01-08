<?php

namespace App\Jicursum\Lib;

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Exceptions\DatabaseException;
use App\Jicursum\Exceptions\IdNotFoundException;
use App\Jicursum\Exceptions\IncorrectInformationException;
use App\Jicursum\Exceptions\MailException;
use App\Jicursum\Exceptions\MissingInformationException;
use App\Jicursum\Modele\DataObject\CompteEnAttente;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\CompteEnAttenteRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use PDOException;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class Email
{
    private static ?PHPMailer $instanceMailer = null;

    public static function getInstanceMailer(): PHPMailer
    {
        if (is_null(Email::$instanceMailer)) {
            $mailer = new PHPMailer(true);
            // Paramètres du serveur
            $mailer->isSMTP();                                      // Utiliser SMTP
            $mailer->Host = 'smtp.gmail.com';                       // Serveur SMTP
            $mailer->SMTPAuth = true;                               // Activer l'authentification SMTP
            $mailer->Username = 'jicursum@gmail.com';               // Nom d'utilisateur SMTP
            $mailer->Password = 'aulilhiyiihbjfga ';                // App password
            $mailer->SMTPSecure = PHPmailer::ENCRYPTION_STARTTLS;   // Activer TLS
            $mailer->Port = 587;                                    // Port TCP pour TLS
            $mailer->CharSet = 'UTF-8';
            Email::$instanceMailer = $mailer;
        }
        return Email::$instanceMailer;
    }

    /**
     * @throws MailException
     */
    public static function envoiEmail(string $destinataire, string $sujet, string $corpsEmailHTML, string $corpsEmailAlt): void
    {
        try {
            $mailer = self::getInstanceMailer();
            // Destinataire
            $mailer->setFrom('jicursum@gmail.com', 'Jicursum');
            $mailer->addAddress($destinataire);

            // Contenu de l'email
            $mailer->isHTML();                                      // Format HTML
            $mailer->Subject = $sujet;
            $mailer->Body = $corpsEmailHTML;
            $mailer->AltBody = $corpsEmailAlt;

            // Envoyer l'email
            $mailer->send();
        } catch (Exception) {
            throw new MailException();
        }
    }

    /**
     * @throws MissingInformationException|MailException
     */
    public static function envoiEmailValidation(Utilisateur $utilisateur): void
    {
        $destinataire = $utilisateur->getEmailAValider();
        if ($destinataire == NULL)
            throw new MissingInformationException("Aucun mail n'est en attente de validation.");
        $sujet = "Validation de l'adresse email";

        // Corps de l'email
        $controleur = $utilisateur->getType();
        if ($controleur == "CompteEnAttente") $controleur = "Ecole"; // à corriger car écrit en dur
        $loginHTML = htmlspecialchars($utilisateur->getLogin());
        $loginURL = rawurlencode($utilisateur->getLogin());
        $nonceURL = rawurlencode($utilisateur->getNonce());
        $URLAbsolue = ConfigurationSite::getURLAbsolue();

        $lienValidationEmail = "$URLAbsolue?action=validerEmail&controleur=$controleur&login=$loginURL&nonce=$nonceURL";
        $corpsEmailHTML = "<p>Cliquez<a href=\"$lienValidationEmail\"> ici </a> pour valider cette email pour le compte JiCursum de login $loginHTML</p>";
        $corpsEmailAlt = "Rendez vous à cette adresse pour confirmer votre adresse email pour le compte Jicursum de login $loginHTML : $lienValidationEmail";

        self::envoiEmail($destinataire, $sujet, $corpsEmailHTML, $corpsEmailAlt);
    }

    /**
     * @throws MissingInformationException|MailException
     */
    public static function envoiEmailDemandeAccesCompte(Etudiant $etudiant, Ecole $ecole): void
    {
        if (!$etudiant->aValideEmail())
            throw new MissingInformationException("L'étudiant n'as pas d'email vérifié.");

        $destinataire = $etudiant->getEmail();
        $sujet = "Vous avez reçu une demande d'accès à votre profil";

        $loginEtudiantURL = rawurlencode($etudiant->getLogin());
        $loginEcoleURL = rawurlencode($ecole->getLogin());
        $loginEcoleHTML = htmlspecialchars($ecole->getLogin());
        $URLAbsolue = ConfigurationSite::getURLAbsolue();
        $lienAccepterdemandeEmail = "$URLAbsolue?action=accepterDemandeAcces&controleur=etudiant&loginEtudiant=$loginEtudiantURL&loginEcole=$loginEcoleURL";
        $lienRefuserdemandeEmail = "$URLAbsolue?action=refuserDemandeAcces&controleur=etudiant&loginEtudiant=$loginEtudiantURL&loginEcole=$loginEcoleURL";
        $corpsEmailHTML = "
        <p>L'école $loginEcoleHTML veut pouvoir consulter votre profil</p>
        <a href=\"$lienAccepterdemandeEmail\">Accepter la demande</a>
        <a href=\"$lienRefuserdemandeEmail\">Refuser la demande</a>
        ";
        $corpsEmailAlt = "L'école $loginEcoleHTML veut pouvoir consulter votre profil. Connecter-vous pour répondre à cette demande";
        self::envoiEmail($destinataire, $sujet, $corpsEmailHTML, $corpsEmailAlt);
    }

    /**
     * @throws DatabaseException
     * @throws IdNotFoundException
     * @throws IncorrectInformationException
     */
    public static function traiterEmailValidation($login, $nonce): void
    {
        try {
            $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
            if ($type == "compteEnAttente") $type = "ecole"; // à corriger car écrit en dur

            /** @var UtilisateurRepository $nomRepository */
            $nomRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($type) . 'Repository';
            /** @var Utilisateur $utilisateur */
            $utilisateur = (new $nomRepository())->recupererParClePrimaire($login);
            if ($utilisateur == NULL && $type=='ecole'){
                $utilisateur = (new CompteEnAttenteRepository())->recupererDemandesEcoleParLogin($login);
            }
            if ($utilisateur == NULL)
                throw new IdNotFoundException("Pas d'utilisateur avec ce login");
            if ($utilisateur->getNonce() != $nonce)
                throw new IncorrectInformationException("Nonce invalide.");

            $sql = "UPDATE Utilisateurs SET emailUtilisateur = :emailAValider,emailAValiderUtilisateur ='', nonceUtilisateur='' WHERE loginUtilisateur =:login";
            $values = [
                "emailAValider" => $utilisateur->getEmailAValider(),
                "login" => $login
            ];
            AbstractRepository::execute($sql, $values);
        } catch (PDOException) {
            throw new DatabaseException("Erreur lors la validation du mail dans la BDD.");
        }
    }

    /**
     * @throws MissingInformationException|MailException
     */
    public static function envoyerEmailDemandeCreationCompte(Utilisateur $utilisateur, bool $acceptation): void
    {
        if (!$utilisateur->aValideEmail())
            throw new MissingInformationException("L'utilisateur n'as pas d'email vérifié.");

        $destinataire = $utilisateur->getEmail();
        $loginHTMl = htmlspecialchars($utilisateur->getLogin());
        $sujet = "Demande de création de compte sur JiCursum";
        $resultatDemande = $acceptation ? 'accepté' : 'refusé';
        $corpsEmail = "Votre demande de création de compte de login $loginHTMl a été $resultatDemande";

        self::envoiEmail($destinataire, $sujet, $corpsEmail, $corpsEmail);
    }

    /**
     * @throws MissingInformationException|MailException
     */
    public static function envoyerMailOublieMdp(Utilisateur $utilisateur): void
    {
        if (!$utilisateur->aValideEmail())
            throw new MissingInformationException("L'utilisateur n'as pas d'email vérifié.");

        $destinataire = $utilisateur->getEmail();
        $login = $utilisateur->getLogin();
        $loginHTMl = htmlspecialchars($login);
        $loginURL = rawurlencode($login);
        $lienChangementMdp = ConfigurationSite::getURLAbsolue() . "?action=afficherFormulaireOublieMdp&login=$loginURL";
        $sujet = "Récupération du compte JiCursum";
        $corpsEmailHTML = "
        <p>Vous avez demandé la reinitialisation de votre mot de passe pour le compte $loginHTMl.
        
        Pour changer votre mot de passe, cliquer<a href=\"$lienChangementMdp\"> ici </a>ou rendez-vous sur le lien suivant : $lienChangementMdp
        
        Si vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet email.
        </p>
        ";
        $corpsEmailAlt = "Vous avez demandé la reinitialisation de votre mot de passe pour le compte $loginHTMl.
        
        Pour changer votre mot de passe, rendez-vous sur le lien suivant: $lienChangementMdp
        
        Si vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet email.";

        self::envoiEmail($destinataire, $sujet, $corpsEmailHTML, $corpsEmailAlt);
    }
}