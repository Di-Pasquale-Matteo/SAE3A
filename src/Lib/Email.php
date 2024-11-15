<?php

namespace App\Jicursum\Lib;

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\UtilisateurAvecEmail;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\Repository\UtilisateurAvecEmailRepository;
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
    public static function envoiEmailValidation(UtilisateurAvecEmail $utilisateurAvecEmail): void
    {
        $destinataire = $utilisateurAvecEmail->getEmailAValider();
        if ($destinataire == null){
            return;
        }
        $sujet = "Validation de l'adresse email";

        // Corps de l'email
        $controleur = $utilisateurAvecEmail->getType();
        $loginURL = rawurlencode($utilisateurAvecEmail->getLogin());
        $nonceURL = rawurlencode($utilisateurAvecEmail->getNonce());
        $URLAbsolue = ConfigurationSite::getURLAbsolue();

        $lienValidationEmail = "$URLAbsolue?action=validerEmail&controleur=$controleur&login=$loginURL&nonce=$nonceURL";
        $corpsEmailHTML = "<a href=\"$lienValidationEmail\">Validation</a>";
        $corpsEmailAlt = "Rendez vous à cette adresse pour confirmer votre adresse email: $lienValidationEmail";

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
        /** @var UtilisateurAvecEmailRepository $nomRepository */
        $nomRepository = 'App\Jicursum\Modele\Repository\\' . ucfirst($type).'Repository';
        /** @var UtilisateurAvecEmail $utilisateurAvecEmail */
        $utilisateurAvecEmail = (new $nomRepository())->recupererParClePrimaire($login);
        if ($utilisateurAvecEmail == NULL) {
            echo "pas d'utilisateur avec ce login";
            return false;
        }
        if ($utilisateurAvecEmail->getNonce() != $nonce) {
            echo "nonce non valide";
            return false;
        }

        $tagsEmail = (new $nomRepository())->getTagEmailUtilisateurEmail($login);
        $nomTable = (new $nomRepository())->getNomTableUtilisateurEmail($login);
        $tagEmail = $tagsEmail['tagEmail'];
        $tagEmailAValider = $tagsEmail['tagEmailAValider'];
        $tagNonce = $tagsEmail['tagNonce'];
        $tagLogin = $tagsEmail['tagLogin'];
        $sql = "UPDATE $nomTable SET $tagEmail = :emailAValider,$tagEmailAValider=\"\", $tagNonce=\"\" WHERE $tagLogin=:login";

        $pdoStatment = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "emailAValider" => $utilisateurAvecEmail->getEmailAValider(),
            "login" => $login
        );

        try {
            $pdoStatment->execute($values);
        }
        catch (\PDOException $e) {
            echo ($e->getMessage());
            return false;
        }
        return true;
    }

    public static function aValideEmail(UtilisateurAvecEmail $utilisateurAvecEmail) : bool
    {
        return $utilisateurAvecEmail->aValideEmail();
    }

    private static function envoyerEmailDemandeCreationCompte(UtilisateurAvecEmail $utilisateurAvecEmail, bool $acceptation) : void{
        if (!$utilisateurAvecEmail->aValideEmail()){
            return;
        }
        $destinataire = $utilisateurAvecEmail->getEmail();
        $loginHTMl = htmlspecialchars($utilisateurAvecEmail->getLogin());
        $sujet = "Demande de création de compte sur JiCursum";
        $resultatDemande = $acceptation? 'accepté' : 'refusé';
        $corpsEmail = "Votre demande de création de compte de login : $loginHTMl a été $resultatDemande";;

        self::envoiEmail($destinataire, $sujet, $corpsEmail, $corpsEmail);
    }

    public static function envoyerEmailDemandeCreationCompteAccepter(UtilisateurAvecEmail $utilisateurAvecEmail) : void{
        self::envoyerEmailDemandeCreationCompte($utilisateurAvecEmail,true);
    }

    public static function envoyerEmailDemandeCreationCompteRefuser(UtilisateurAvecEmail $utilisateurAvecEmail) : void{
        self::envoyerEmailDemandeCreationCompte($utilisateurAvecEmail,false);
    }

}