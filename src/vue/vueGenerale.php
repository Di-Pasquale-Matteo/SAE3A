<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../ressources/css/styleGeneral.css">
    <meta charset="UTF-8">
    <title><?php /** @var string $titre */

        use App\Jicursum\Lib\ConnexionUtilisateur;
        use App\Jicursum\Controleur\ControleurEtudiant;

        echo $titre; ?></title>
</head>
<body>
<?=ConnexionUtilisateur::getTypeUtilisateurConnecte(); ?>
<header>
    <a href="controleurFrontal.php">JiCursum</a>
    <nav>
        <ul>
            <?php
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            $nomClasseControleur = 'App\Jicursum\Controleur\\Controleur' . ucfirst($type);
            $boutons_nav = $nomClasseControleur::getBoutonsNav();
            foreach ($boutons_nav as $nomBouton => $actionBouton){
                echo "<li><a href='controleurFrontal.php?action=$actionBouton' >".$nomBouton."</a></li>";
            }

            ?>
        </ul>
        <img src='../ressources/images/settings.svg' alt='Logo paramètres'>
        <?php
        if ($type == 'Etudiant'){
            echo "<p>".ControleurEtudiant::getNomPrenomEtudiantConnecte()."</p>";
        }
        ?>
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