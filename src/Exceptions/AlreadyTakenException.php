<?php

namespace App\Jicursum\Exceptions;

class AlreadyTakenException extends \Exception
{
    protected $message = "L'élément est déjà attribué, utilisez-en un autre.";
}