<?php
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Controleur\ControleurEtudiant;
/** @var string $titre */
$type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
/** @var ControleurUtilisateur $nomClasseControleur */
$nomClasseControleur = 'App\Jicursum\Controleur\\Controleur' . ucfirst($type);
?>
<!--suppress HtmlUnknownTarget -->
<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>JiCursum | <?=$titre?></title>
<!--Font Oswald de google fonts-->
    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap' rel='stylesheet'>
<!--CSS du Framework BootStrap-->
    <link rel='stylesheet' href='../node_modules/bootstrap/dist/css/bootstrap.min.css'>
<!--CSS personnel : Important du charger après BootStrap ! Pour override des classes-->
    <link rel='stylesheet' href='../ressources/css/style.css'>
    <!--Script personnel-->
    <script src='../ressources/js/script.js'></script>
</head>
<body class='d-flex flex-column'>
<header class='d-flex justify-content-between align-items-center py-3'>
    <div class='d-flex align-items-center'>
        <img class='mx-3' id='logoSite' alt='Logo du Site' src='../ressources/images/Logo.png'>
        <h1 class='h-25'><a class='title-font' href='controleurFrontal.php?action=afficherVueParDefaut&controleur=<?=$type?>'>JiCursum - <?=ucfirst($type)?></a></h1>
    </div>
<?php
if ($type == 'etudiant') :
    $nomPrenomEtudiant = htmlspecialchars(ControleurEtudiant::getNomPrenomEtudiantConnecte()); ?>
    <h2><?=$nomPrenomEtudiant?></h2>
<?php endif; ?>

    <nav class="me-4 d-flex align-items-center flex-column">
        <button class="burger-menu" id="burgerMenu" onclick="toggleBurgerMenu()">☰</button>
        <div class="navbar-links">
            <?php
            $boutons_nav = $nomClasseControleur::getBoutonsNav();
            foreach ($boutons_nav as $nomBouton => $valeur) :
            if (is_array($valeur)) : ?>
            <div class="dropdown">
                <a class="dropbtn"><?= $nomBouton ?></a>
                <div class="dropdown-content">
                    <?php foreach ($valeur as $nomSousBouton => $actionSousBouton) : ?>
                        <a href="controleurFrontal.php?action=<?= $actionSousBouton ?>"><?= $nomSousBouton ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else : ?>
            <a class="mx-2" href="controleurFrontal.php?action=<?= $valeur ?>"><?= $nomBouton ?></a>
            <?php endif;
            endforeach; ?>
            <div class="dropdown">
                <img class="dropbtn p-3 mx-2" id="settings" src="../ressources/images/button_icons/settings.svg" alt="Logo paramètres">
                <div class="dropdown-content" id="accessibility-controls">
                    <div class="btn-group w-100">
                        <button class="btn btn-light" id="increase-font">A+</button>
                        <button class="btn btn-light" id="decrease-font">A-</button>
                        <button class="btn btn-light" id="toggle-contrast">Contraste</button>
                        <button class="btn btn-light" id="reset">Réinitialiser</button>
                    </div>
                    <?php if(ConnexionUtilisateur::estConnecte()) : ?>
                        <a href='controleurFrontal.php?action=afficherFormulaireModificationMdp'>Modifier mot de passe</a>
                        <a href="controleurFrontal.php?action=authentification">Déconnexion</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

</header>
<main class='flex-grow-1 d-flex flex-column align-items-center justify-content-center py-2'>
    <?php
    /** @var string $cheminCorpsVue */
    require __DIR__ . "/$cheminCorpsVue";
    ?>
</main>

<footer class='bg-dark d-flex align-items-center justify-content-evenly p-2'>
    <div class='container'>
        <p>
            <strong>UNIVERSITÉ DE MONTPELLIER</strong>
            <br>
            163 rue Auguste Broussonnet
            <br>
            34090 Montpellier
        </p>
    </div>

    <!--<div class='container'>
    <div class='row justify-content-center'>
        <img class='icon rounded-circle bg-white p-3 shadow' src='../ressources/images/facebook.svg' alt='Facebook'>
        <img class='icon rounded-circle bg-white p-3 shadow' src='../ressources/images/instagram.svg' alt='Instagram'>
        <img class='icon rounded-pill bg-white p-3 shadow' src='../ressources/images/linkedin.svg' alt='LinkedIn'>
    </div>
    <div class='row justify-content-center'>
        <img class='icon rounded-circle bg-white p-3 shadow' src='../ressources/images/pinterest.svg' alt='Pinterest'>
        <img class='icon rounded-circle bg-white p-3 shadow' src='../ressources/images/twitterx.svg' alt='Twitter X'>
        <img class='icon rounded-pill bg-white p-3 shadow' src='../ressources/images/youtube.svg' alt='YouTube'>
    </div>
</div>-->

    <img id='Logo_UM_IUT' src='../ressources/images/UM_et_IUT.png' alt="Logo de l'Université de Montpellier et de l'I.U.T Montpellier Sète">
</footer>
<!--conteneur des messages flash-->
<div class='messagesFlash d-flex flex-column align-items-end'>
    <?php
    /** @var string[] $messagesFlash */
    foreach($messagesFlash as $type => $messageFlash) : ?>
        <div class='alert alert-<?=$type?> d-flex justify-content-between align-items-center'>
            <div class='alert-content d-flex align-items-center justify-content-evenly me-2'>
                <img class='me-2' src='../ressources/images/alerts_icons/<?=$type?>-fill.svg' alt='alert symbol'>
                <span class='alert-message'><?=$messageFlash[0]?></span>
            </div>
            <button type='button' class='btn-close' aria-label='Close'></button>
        </div>
    <?php endforeach;?>
</div>
<!--Script JS de BootStrap-->
<script src='../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>