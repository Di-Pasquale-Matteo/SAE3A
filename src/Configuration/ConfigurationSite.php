<?php

namespace App\Jicursum\Configuration;
class ConfigurationSite{

    public static function getURLAbsolue(): String{
        $repoName = basename(dirname(__DIR__, 2));
        return "http://127.0.0.1/$repoName/web/controleurFrontal.php";
    }

    public static function getDebug(): bool{
        return true;
    }
}