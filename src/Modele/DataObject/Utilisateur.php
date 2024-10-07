<?php

namespace App\Jicursum\Modele\DataObject;

abstract class Utilisateur{
    private String $login;
    private String $password;

    public function __construct(String $login, String $password)
    {
        $this->login = $login;
        $this->password = $password;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }
    
    
}