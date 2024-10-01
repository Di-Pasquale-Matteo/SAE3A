<body>
<?php
/** @var \App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole[] $ecoles */
foreach ($ecoles as $ecole) {
    $loginHTML = htmlspecialchars($ecole->getLogin());
    echo '<p> Ecole de login ' .$loginHTML . '</p>';
}
echo '========================================';
/**@var \App\Jicursum\Modele\UtilisateurDataObject\DataObject\Professeur[] $professeurs */
foreach ($professeurs as $professeur) {
    $loginHTML = htmlspecialchars($professeur->getLogin());
    echo '<p> Professeur de login ' . $loginHTML . '</p>';
}
?>
</body>
