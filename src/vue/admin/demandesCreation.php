<?php
/** @var Ecole[] $ecoles */

use App\Jicursum\Modele\DataObject\Ecole;
?>
<table>
    <tbody>
    <?php
    foreach ($ecoles as $ecole) {
        $loginHTML = htmlspecialchars($ecole->getLogin());
        $loginURL = rawurlencode($ecole->getLogin());
        echo '<tr>
        <td>Ecole de login ' .$loginHTML .'</td>
        <td><a href=controleurFrontal.php?controleur=administrateur&action=afficherGestionDemandeCreation&login='.$loginURL.'>Gérer la demande</a></td>
        </tr>';
    }
    ?>
    </tbody>
</table>
