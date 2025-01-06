<?php

namespace App\Jicursum\Exceptions;

class FileImportException extends \Exception
{
    protected $message = "Erreur lors de l'importation du fichier de notes.";
}