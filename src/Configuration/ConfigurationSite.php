<?php

namespace App\Jicursum\Configuration;
class ConfigurationSite{

    public static function getURLAbsolue(): String{
        $repoName = basename(dirname(__DIR__, 2));
        return "https://webinfo.iutmontp.univ-montp2.fr/~canoc/$repoName/web/controleurFrontal.php";
    }

    public static function getDebug(): bool{
        return true;
    }
}