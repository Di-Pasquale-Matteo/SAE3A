<?php

namespace App\Jicursum\Exceptions;

class UnallowedException extends \Exception
{
    protected $message = "L'accès vous a été refusé.";
}