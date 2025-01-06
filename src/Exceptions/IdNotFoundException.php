<?php

namespace App\Jicursum\Exceptions;

class IdNotFoundException extends \Exception
{
    protected $message = "L'élément n'as pas de correspondance dans la BDD.";
}