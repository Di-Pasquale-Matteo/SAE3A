<?php
/** @var Ecole[] $ecoles */
use App\Jicursum\Modele\DataObject\Ecole;
$prefix = "controleurFrontal.php?controleur=administrateur&login=";


echo "<style>tr{height: 4em;} table{width: 30vw}</style>";
if(!empty($ecoles)) {
    echo "<h2>Demandes de Création de comptes d'Écoles</h2>
    <table class='text-center'>
        <tbody>
            <tr>
                <th>Login de l'École</th>
                <th colspan='2'>Choix</th>
            </tr>\n";
    foreach ($ecoles as $ecole) {
        $login = $ecole->getLogin();
        $loginHTML = htmlspecialchars($login);
        $loginURL = rawurlencode($login);
        echo "        <tr>
            <td>$loginHTML</td>
            <td><a class='btn btn-success' href='{$prefix}{$loginURL}&action=accepterDemande'>Accepter</a></td>
            <td><a class='btn btn-danger' href='{$prefix}{$loginURL}&action=refuserDemande'>Refuser</a></td>
        </tr>\n";
    }
    echo "        </tbody>
    </table>\n";
} else
    echo '<h2>Aucune demande en attente !</h2>';
