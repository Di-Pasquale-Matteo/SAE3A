<?php

namespace App\Jicursum\Exceptions;

class NotConnectedException extends \Exception
{
    protected $message = "Vous n'êtes pas connecté";
}