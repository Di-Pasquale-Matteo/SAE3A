<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../ressources/styleGenerale.css">
    <meta charset="UTF-8">
    <title><?php
        /** @var string $titre */
        echo $titre; ?></title>
</head>
<body>
<header>
    <nav>
        <!-- Votre menu de navigation ici -->
    </nav>
</header>
<main>
    <?php
    /** @var string $cheminCorpsVue */
    require __DIR__ . "/{$cheminCorpsVue}";
    ?>
</main>
<footer>
    <p>
        JiCursum de Jikaku
    </p>
</footer>
</body>
</html>
