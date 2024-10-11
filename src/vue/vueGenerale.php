<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../ressources/css/styleGeneral.css">
    <meta charset="UTF-8">
    <title><?php /** @var string $titre */
        echo $titre; ?></title>
</head>
<body>
<header>
    <a href="controleurFrontal.php?action=afficherAccueil">JiCursum</a>
    <nav>
        <ul>
            <li>
                <a href="controleurFrontal.php?action=afficherAccueil">Accueil</a>
            </li>
            <li>
                <a href="controleurFrontal.php?action=afficherImporterNotes">Importer des Notes</a>
            </li>
        </ul>
        <img src="../ressources/images/settings.svg" alt="Settings Icon">
    </nav>
</header>
<main>
    <?php
    /** @var string $cheminCorpsVue */
    require __DIR__ . "/{$cheminCorpsVue}";
    ?>
</main>

<?php
/** @var String $message */
if(!empty($message)){
    echo "<div id='notification-box'>\n
    <span class='close-btn' onclick='closeNotification()'>×</span>
    <p>$message</p>
</div>";
}
?>


<footer>
    <img id="Logo_UM" src="../ressources/images/Logo_UM.png" alt="Logo de l'Université de Montpellier">
    <img src="../ressources/images/Logo_IUT.png" alt="Logo de l'IUT Montpellier Sète">
</footer>

<script src="../ressources/js/script.js"></script>

</body>
</html>