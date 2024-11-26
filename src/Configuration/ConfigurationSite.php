<?php

namespace App\Jicursum\Configuration;
class ConfigurationSite{

    public static function getURLAbsolue(): String{
        $repoName = basename(dirname(__DIR__, 2));
        return "http://localhost/$repoName/web/controleurFrontal.php";
    }
}