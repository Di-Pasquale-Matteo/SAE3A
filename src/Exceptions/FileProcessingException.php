<?php

namespace App\Jicursum\Exceptions;

class FileProcessingException extends \Exception
{
    protected $message = "Error lors du traitement du fichier excel";
}