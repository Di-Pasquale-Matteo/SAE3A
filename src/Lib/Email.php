<?php

namespace App\Jicursum\Lib;


// Inclure l'autoload de Composer
require_once __DIR__ . '/../../vendor/autoload.php';
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\Repository\EtudiantRepository;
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
            echo 'Le message a été envoyé avec succès';
        }

        catch
        (Exception $e) {
            echo "Le message n'a pas pu être envoyé. Erreur : {$mailer->ErrorInfo}}";
        }
    }
    public static function envoiEmailValidation(Etudiant $etudiant): void
    {
        $destinataire = $etudiant->getEmailAValiderEtudiant();
        if ($destinataire == null){
            return;
        }
        $sujet = "Validation de l'adresse email";

        // Corps de l'email
        $loginURL = rawurlencode($etudiant->getLogin());
        $nonceURL = rawurlencode($etudiant->getNonceEtudiant());
        $URLAbsolue = ConfigurationSite::getURLAbsolue();
        $lienValidationEmail = "$URLAbsolue?action=validerEmail&controleur=etudiant&login=$loginURL&nonce=$nonceURL";
        $corpsEmailHTML = "<a href=\"$lienValidationEmail\">Validation</a>";
        $corpsEmailAlt = "Vous ne pouvez pas confirmer votre email car votre client mail ne supporte pas les liens";

        self::envoiEmail($destinataire, $sujet, $corpsEmailHTML, $corpsEmailAlt);
    }

    public static function envoiEmailDemandeAccesCompte(Etudiant $etudiant, Ecole $ecole):void
    {
        if (!$etudiant->aValideEmailEtudiant()){
            return;
        }
        $destinataire = $etudiant->getMailEtudiant();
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
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($login);
        if ($etudiant == NULL) {
            return false;
        }
        if ($etudiant->getNonceEtudiant() != $nonce) {
            return false;
        }
        $sql = "UPDATE utilisateurs SET emailEtudiant=emailAValiderEtudiant,emailAValiderEtudiant=\"\", nonceEtudiant=\"\" WHERE loginEtudiant=:login";
        $pdoStatment = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array("login" => $login);
        try {
            $pdoStatment->execute($values);
        }
        catch (\PDOException $e) {
            return false;
        }
        return true;
    }

    public static function aValideEmail(Utilisateur $etudiant) : bool
    {

        return $etudiant->aValideEmailEtudiant();
    }

}