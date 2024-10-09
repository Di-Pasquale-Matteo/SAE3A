<body>
<?php
/** @var Ecole[] $ecoles */

use App\Jicursum\Modele\DataObject\Ecole;

foreach ($ecoles as $ecole) {
    $loginHTML = htmlspecialchars($ecole->getLogin());
    $loginURL = rawurlencode($ecole->getLogin());
    echo '<p> Ecole de login ' .$loginHTML . ' | <a href=controleurFrontal.php?controleur=administrateur&action=afficherGestionDemandeCreation&login='.$loginURL.'>Gérer la demande</a></p>';
}

?>
</body>
