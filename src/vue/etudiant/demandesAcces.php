<?php
use App\Jicursum\Modele\DataObject\Ecole;

/** @var Ecole[] $ecoles */
/** @var string $etudiantLogin */
$etudiantLoginURL = rawurlencode($etudiantLogin);
?>
    <table>
        <thead>
        <tr>
            <th>Login de l'école</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php
        if(!empty($ecoles)){
            foreach ($ecoles as $index => $e) {
                $loginHTML = htmlspecialchars($e->getLogin());
                $loginURL = rawurlencode($e->getLogin());
                echo "<tr>
        <td>$loginHTML</td>
                    <td><a href=controleurFrontal.php?controleur=etudiant&action=afficherGestionDemandeAcces&etudiantLogin=$etudiantLoginURL&loginEcole=$loginURL>Gérer la demande</a></td>
        </tr>\n";
            }
        }
        else{
            echo '<td>Aucune demande en attente !</td>';
        }
        ?>
        </tbody>
    </table>