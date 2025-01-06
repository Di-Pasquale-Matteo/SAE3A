<?php

namespace App\Jicursum\Lib;

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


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
    public static function envoiEmail(String $destinataire, String $sujet, String $corpsEmailHTML, String $corpsEmailAlt){
        $mailer = self::getInstanceMailer();
        try
        {
            // Destinataire
            $mailer->setFrom( 'jicursum@gmail.com', 'Jicursum');
            $mailer->addAddress($destinataire);

            // Contenu de l'email
            $mailer->isHTML(true);                                  // Format HTML
            $mailer->Subject = $sujet;
            $mailer->Body = $corpsEmailHTML;
            $mailer->AltBody = $corpsEmailAlt;

            // Envoyer l'email
            $mailer->send();
        }

        catch
        (Exception $e) {
            MessageFlash::ajouter("warning","Le mail n'a pas pu être envoyé");
        }
        MessageFlash::ajouter("success","Le mail a été envoyé avec succés");
    }
    public static function envoiEmailValidation(Utilisateur $utilisateur): void
    {
        $destinataire = $utilisateur->getEmailAValider();
        if ($destinataire == null){
            return;
        }
        $sujet = "Validation de l'adresse email";

        // Corps de l'email
        $controleur = $utilisateur->getType();
        $loginHTML = htmlspecialchars($utilisateur->getLogin());
        $loginURL = rawurlencode($utilisateur->getLogin());
        $nonceURL = rawurlencode($utilisateur->getNonce());
        $URLAbsolue = ConfigurationSite::getURLAbsolue();

        $lienValidationEmail = "$URLAbsolue?action=validerEmail&controleur=$controleur&login=$loginURL&nonce=$nonceURL";
        $corpsEmailHTML = "<p>Cliquez<a href=\"$lienValidationEmail\"> ici </a> pour valider cette email pour le compte JiCursum de login $loginHTML</p>";
        $corpsEmailAlt = "Rendez vous à cette adresse pour confirmer votre adresse email pour le compte Jicursum de login $loginHTML : $lienValidationEmail";

        self::envoiEmail($destinataire, $sujet, $corpsEmailHTML, $corpsEmailAlt);
    }

    public static function envoiEmailDemandeAccesCompte(Etudiant $etudiant, Ecole $ecole):void
    {
        if (!$etudiant->aValideEmail()){
            return;
        }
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

    public static function traiterEmailValidation($login, $nonce): bool
    {
        $type = UtilisateurRepository::recupererTypeUtilisateurParLogin($login);
        if ($type == null){
            //throw new \Exception("Problème pour récuperer le type de l'utilisateur");   A modifier pour la gestion d'erreur
            return false;
        }
        /** @var UtilisateurRepository $nomRepository */
        $nomRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($type).'Repository';
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new $nomRepository())->recupererParClePrimaire($login);
        if ($utilisateur == NULL && $type=='ecole'){
            $utilisateur = (new EcoleRepository)->recupererDemandesEcoleParLogin($login);
        }
        if ($utilisateur == NULL) {
            MessageFlash::ajouter("warning", "Erreur de Login");
            return false;
        }
        if ($utilisateur->getNonce() != $nonce) {
            MessageFlash::ajouter("warning", "Nonce invalide");
            return false;
        }

        $sql = "UPDATE Utilisateurs SET emailUtilisateur = :emailAValider,emailAValiderUtilisateur =\"\", nonceUtilisateur=\"\" WHERE loginUtilisateur =:login";

        $pdoStatment = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            "emailAValider" => $utilisateur->getEmailAValider(),
            "login" => $login
        ];

        try {
            $pdoStatment->execute($values);
        }
        catch (\PDOException $e) {
            echo ($e->getMessage());
            return false;
        }
        return true;
    }

    public static function aValideEmail(Utilisateur $utilisateur) : bool
    {
        return $utilisateur->aValideEmail();
    }

    private static function envoyerEmailDemandeCreationCompte(Utilisateur $utilisateur, bool $acceptation) : void{
        if (!$utilisateur->aValideEmail()){
            return;
        }
        $destinataire = $utilisateur->getEmail();
        $loginHTMl = htmlspecialchars($utilisateur->getLogin());
        $sujet = "Demande de création de compte sur JiCursum";
        $resultatDemande = $acceptation? 'accepté' : 'refusé';
        $corpsEmail = "Votre demande de création de compte de login $loginHTMl a été $resultatDemande";

        self::envoiEmail($destinataire, $sujet, $corpsEmail, $corpsEmail);
    }

    public static function envoyerEmailDemandeCreationCompteAccepter(Utilisateur $utilisateur) : void{
        self::envoyerEmailDemandeCreationCompte($utilisateur,true);
    }

    public static function envoyerEmailDemandeCreationCompteRefuser(Utilisateur $utilisateur) : void{
        self::envoyerEmailDemandeCreationCompte($utilisateur,false);
    }

    public static function envoyerMailOublieMdp(Utilisateur $utilisateur): void{
        if (!$utilisateur->aValideEmail()){
            return;
        }
        $destinataire = $utilisateur->getEmail();
        $login = $utilisateur->getLogin();
        $loginHTMl = htmlspecialchars($login);
        $loginURL = rawurlencode($login);
        $lienChangementMdp = ConfigurationSite::getURLAbsolue() . "?action=reinitialiserMdp&login=$loginURL";
        $sujet = "Récupération du compte JiCursum";
        $corpsEmailHTML = "
        <p>Vous avez demandez la reinitialisation de votre mot de passe pour le compte $loginHTMl.
        
        Pour changer votre mot de passe, cliquer<a href=\"$lienChangementMdp\"> ici </a>ou rendez-vous sur le lien suivant: $lienChangementMdp
        
        Si vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet email.
        </p>
        ";
        $corpsEmailAlt = "Vous avez demandez la reinitialisation de votre mot de passe pour le compte $loginHTMl.
        
        Pour changer votre mot de passe, rendez-vous sur le lien suivant: $lienChangementMdp
        
        Si vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet email.";

        self::envoiEmail($destinataire, $sujet, $corpsEmailHTML, $corpsEmailAlt);
    }

}