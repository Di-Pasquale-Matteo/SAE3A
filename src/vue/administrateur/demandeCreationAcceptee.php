<?php
/** @var Ecole $compteAttente */

use App\Jicursum\Modele\DataObject\Ecole;

$loginHTML = htmlspecialchars($compteAttente->getLogin());
?>
<link rel="stylesheet" href="../ressources/css/styleTitreTableauCentre.css">
<table>
    <thead>
    <tr>
        <th>
            La demande de l'école de login <?= $loginHTML ?> a bien été acceptée !
        </th>
    </tr>
    </thead>
</table>
<?php
require_once(__DIR__ . "/demandesCreation.php");
?>
