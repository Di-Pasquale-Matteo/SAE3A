<?php

namespace App\Jicursum\Configuration;
class ConfigurationSite{

    public static function getURLAbsolue(): String{
        $repoName = basename(dirname(dirname(__DIR__)));
        return "http://127.0.0.1/$repoName/web/controleurFrontal.php";
    }
}