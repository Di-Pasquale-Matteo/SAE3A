<?php
/** @var Ecole $compteAttente */

use App\Jicursum\Modele\DataObject\Ecole;

echo "<p>La demande de l'école de login ".htmlspecialchars($compteAttente->getLogin())." a bien été accepté !</p>";

require_once(__DIR__ . "/demandesCreation.php");
?>
