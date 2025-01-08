<?php

use App\Jicursum\Modele\DataObject\CompteEnAttente;
/** @var CompteEnAttente[] $ecoles */
$prefix = "controleurFrontal.php?controleur=administrateur&login=";

if(!empty($ecoles)) : ?>
    <style>tr{height: 4em;}</style>
    <h2 class="mb-5">Demandes de Création de comptes d'Écoles</h2>
    <table class='text-center'>
        <tbody>
            <tr>
                <th class='w-25'>Login de l'École</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Formation</th>
                <th>Établissement</th>
                <th colspan='2'>Choix</th>
            </tr>
    <?php foreach ($ecoles as $ecole) :
        $login = $ecole->getLogin();
        $loginHTML = htmlspecialchars($login);
        $loginURL = rawurlencode($login);
        $nomHTML = htmlspecialchars($ecole->getNomCompteAttente());
        $prenomHTML = htmlspecialchars($ecole->getPrenomCompteAttente());
        $formationHTML = htmlspecialchars($ecole->getFormation());
        $etablissementHTML = htmlspecialchars($ecole->getEtablissementCompteAttente());
        ?>
        <tr>
            <td><?=$loginHTML?></td>
            <td><?=$nomHTML?></td>
            <td><?=$prenomHTML?></td>
            <td><?=$formationHTML?></td>
            <td><?=$etablissementHTML?></td>
            <td><a class='btn btn-success' href='<?=$prefix?><?=$loginURL?>&action=accepterDemande'>Accepter</a></td>
            <td><a class='btn btn-danger' href='<?=$prefix?><?=$loginURL?>&action=refuserDemande'>Refuser</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
<?php else : ?>
    <h2>Aucune demande en attente !</h2>
<?php endif; ?>