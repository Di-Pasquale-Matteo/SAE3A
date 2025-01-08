<?php

namespace App\Jicursum\Exceptions;

class DatabaseException extends \Exception
{
    protected $message = "Erreur lors de l'accès à la base de données.";
}
