<?php

namespace App\Jicursum\Exceptions;

class MissingInformationException extends \Exception
{
    protected $message = 'Il manque des informations dans votre requête.';
}