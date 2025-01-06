<?php

namespace App\Jicursum\Exceptions;

use PHPMailer\PHPMailer\Exception;

class MailException extends Exception
{
    protected $message = "Erreur lors de l'envoi du mail.";
}