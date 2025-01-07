<?php

namespace App\Jicursum\Modele\Repository\StrategieCreationEtudiant;

interface StrategieCreationEtudiant
{
    function getLogin(): String;

    function getMotDePasse(): String;

    function getEmail(): String;

}