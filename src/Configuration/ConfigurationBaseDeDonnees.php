<?php
namespace App\Jicursum\Configuration;

class ConfigurationBaseDeDonnees
{

    static private array $configurationBaseDeDonnees = array(
        'nomHote' => 'webinfo.iutmontp.univ-montp2.fr',
        'nomBaseDeDonnees' => 'SAE3A_Q1D',
        'port' => '3316',
        'login' => 'deboissesont',
        'motDePasse' => 'phpMyAdmin'
    );

    static public function getNomHote(): string
    {
        return ConfigurationBaseDeDonnees::$configurationBaseDeDonnees['nomHote'];
    }

    static public function getPort(): string
    {
        return ConfigurationBaseDeDonnees::$configurationBaseDeDonnees['port'];
    }

    static public function getNomBaseDeDonnees(): string
    {
        return ConfigurationBaseDeDonnees::$configurationBaseDeDonnees['nomBaseDeDonnees'];
    }

    static public function getPassword(): string
    {
        return ConfigurationBaseDeDonnees::$configurationBaseDeDonnees['motDePasse'];
    }

    static public function getLogin(): string
    {
        return ConfigurationBaseDeDonnees::$configurationBaseDeDonnees['login'];
    }
}
