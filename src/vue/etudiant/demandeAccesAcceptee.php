<?php
/** @var Ecole $ecole*/

use App\Jicursum\Modele\DataObject\Ecole;

echo "<p>La demande de l'école de login ".$ecole->getLogin()." a bien été acceptée !</p>";
require_once(__DIR__ . "/demandesAcces.php");
?>
