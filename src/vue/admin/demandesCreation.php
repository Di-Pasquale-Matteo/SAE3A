<body>
<?php
/** @var \App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole[] $ecoles */
foreach ($ecoles as $ecole) {
    $loginHTML = htmlspecialchars($ecole->getLogin());
    $loginURL = rawurlencode($ecole->getLogin());
    echo '<p> Ecole de login ' .$loginHTML . ' | <a href=controleurFrontal.php?action=afficherGestionDemandeCreation&login='.$loginURL.'>Gérer la demande</a></p>';
}
echo '========================================';
/**@var \App\Jicursum\Modele\UtilisateurDataObject\DataObject\Professeur[] $professeurs */
foreach ($professeurs as $professeur) {
    $loginHTML = htmlspecialchars($professeur->getLogin());
    $loginURL = rawurlencode($professeur->getLogin());
    echo '<p> Professeur de login ' . $loginHTML . ' | <a href=controleurFrontal.php?action=afficherGestionDemandeCreation&login='.$loginURL.'>Gérer la demande</a></p>';
}
?>
</body>
