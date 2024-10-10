<?php
use App\Jicursum\Modele\DataObject\Ecole;

/** @var Ecole[] $ecoles */
/** @var string $loginEtudiant */
$loginEtudiantURL = rawurlencode($loginEtudiant);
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
        foreach ($ecoles as $index => $e) {
            $loginHTML = htmlspecialchars($e->getLogin());
            $loginURL = rawurlencode($e->getLogin());
            echo "<tr>
        <td>$loginHTML</td>
                    <td><a href=controleurFrontal.php?controleur=etudiant&action=afficherGestionDemandeAcces&loginEtudiant=$loginEtudiantURL&loginEcole=$loginURL>Gérer la demande</a></td>
        </tr>\n";
        }
        ?>
        </tbody>
    </table>