<?php
use App\Jicursum\Modele\DataObject\Ecole;
/** @var Ecole[] $ecoles */
/** @var string $etudiantLogin */
$etudiantLoginURL = rawurlencode($etudiantLogin);

echo "<style>tr{height: 4em;} table{width: 30vw} a{color: var(--clouds)} td{text-align: center}</style>";
if(!empty($ecoles)) {
    echo "
    <h2>Demandes des Écoles à l'accès à votre profil</h2>
    <table>
        <tbody>\n";
    foreach ($ecoles as $ecole) {
        $loginHTML = htmlspecialchars($ecole->getLogin());
        $loginURL = rawurlencode($ecole->getLogin());
        echo "        <tr>
            <td>Ecole de login $loginHTML</td>
            <td><a href=controleurFrontal.php?controleur=etudiant&action=afficherGestionDemandeAcces&etudiantLogin=$etudiantLoginURL&loginEcole=$loginURL>Gérer la demande</a></td>
        </tr>\n";
    }
    echo "        </tbody>
    </table>\n";
} else
    echo '<h2>Aucune demande en attente !</h2>';

