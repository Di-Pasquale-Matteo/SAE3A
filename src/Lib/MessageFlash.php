<?php
namespace App\Jicursum\Lib;

use App\Jicursum\Modele\HTTP\Session;

class MessageFlash
{
    /* Les messages flash ont 3 types possible :
     * "success" pour les actions réussies
     * "info" pour informer du résultat d'une action (ex: authentification refusée)
     * "warning" pour informer d'une erreur lors de l'action (ex: champ obligatoire pas remplis)
     */

    // Les messages sont enregistrés en session associée à la clé suivante
    private static string $cleFlash = "_messagesFlash";

    // $type parmi "success", "info", "warning"
    public static function ajouter(string $type, string $message): void
    {
        $messageFlash = self::lireTousMessages();
        $messageFlash[$type][] = $message;
        Session::getInstance()->enregistrer(self::$cleFlash,$messageFlash);
    }

    public static function contientMessage(string $type): bool
    {
        if (!Session::getInstance()->contient(self::$cleFlash)){
            return false;
        }
        $messagesFlash = Session::getInstance()->lire(self::$cleFlash);
        return isset($messagesFlash[$type]);
    }

    // Attention : la lecture doit détruire le message
    public static function lireMessages(string $type): array
    {
        if (!self::contientMessage($type)){
            return [];
        }
        $messagesFlash = Session::getInstance()->lire(self::$cleFlash);
        $messageType = $messagesFlash[$type];
        unset($messagesFlash[$type]);
        Session::getInstance()->enregistrer(self::$cleFlash,$messageType);
        return $messageType;
    }

    public static function lireTousMessages() : array
    {
        if (!Session::getInstance()->contient(self::$cleFlash)) {
            return [];
        }
        $messageFlash = Session::getInstance()->lire(self::$cleFlash) ?? [];
        Session::getInstance()->supprimer(self::$cleFlash);
        return $messageFlash;
    }

}

