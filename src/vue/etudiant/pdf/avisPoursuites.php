<?php
/** @var array $data */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset='UTF-8'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JiCursum | Fiche d'avis de poursuite d'études</title>
    <style>
        .PdfCreator {
            font-family: Arial, sans-serif;
            color: #000;
            font-size: 11px;

            .image-layout {
                display: block;
                position: relative;
            }

            .image-container {
                margin-bottom: 20px;
            }

            .image-container img {
                width: 200px;
                background-color: gray;
                display: inline-block;
            }

            .image-container.left {
                float: left;
                margin-right: 20px; /* Espacement entre les images */
                background-color: white;
            }

            .image-container.right {
                float: right;
            }

            .image-layout::after {
                content: "";
                clear: both;
                display: table;
            }

            img {
                width: 200px;
                background-color: gray;
                display: inline-block;
            }

            h1, h2, h3 {
                text-align: center;
                margin: 10px 0;
                color: #444;
            }

            .info-section, .avis-section {
                margin: 20px 0;
            }

            .info-section table, .avis-section table, table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }

            .info-section table td,
            .avis-section table td,
            table th,
            table td {
                border: 1px solid #000;
                padding: 10px;
                text-align: left;
            }

            table th {
                background-color: #f2f2f2;
                text-align: center;
            }

            tbody tr td:first-child {
            }

            .avis-section td[rowspan] {
                text-align: center;
                vertical-align: middle;
            }

            thead th {
                background-color: #f2f2f2;
            }

            .signature {
                margin-top: 40px;
                text-align: right;
            }

            .signature p {
                margin: 5px 0;
            }

            table td {
                text-align: center;
            }

            .info-section table td:first-child {
                width: 30%; /* Réduit la largeur de la première colonne */
                text-align: left; /* Optionnel : alignement à gauche pour le texte */
            }

            .info-section table td:last-child {
                width: 70%; /* Augmente la largeur de la deuxième colonne */
            }

            .tableau-avis td:first-child,
            .tableau-avis td:nth-child(2) {
                width: 20%;
            }
        }
    </style>
</head>
<body>
<div class='PdfCreator'>
    <div class="image-layout">
        <div class="image-container left">
            <img src="<?= htmlspecialchars($data['cheminImage1']) ?>" alt="Logo de l'Université de Montpellier ainsi que l'I.U.T Montpellier-Sète">
        </div>
        <div class="image-container right">
            <img src="<?= htmlspecialchars($data['cheminImage2']) ?>" alt="Logo de l'Université de Montpellier ainsi que l'I.U.T Montpellier-Sète">
        </div>
    </div>

    <h1>Fiche Avis Poursuite d’Études - Promotion 2023-2024</h1>
    <h3>Département Informatique</h3>
    <h3>IUT Montpellier-Sète</h3>
    <br>

    <!-- Section Information Étudiant -->
    <div class="info-section">
        <h2>FICHE D’INFORMATION ÉTUDIANT(E)</h2>
        <hr>
        <table>
            <tbody>
            <tr>
                <td>NOM</td>
                <td><?= htmlspecialchars($data['nom']) ?></td>
            </tr>
            <tr>
                <td>Prénom</td>
                <td><?= htmlspecialchars($data['prenom']) ?></td>
            </tr>
            <tr>
                <td>Apprentissage en BUT 3 : (oui/non)</td>
                <td><?= ($data["alternance"]) ? "oui" : "non" ?></td>
            </tr>
            <tr>
                <td>Parcours BUT</td>
                <td><?= htmlspecialchars($data["parcours"]) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <br>

    <!-- Section Avis Pédagogique -->
    <div class="avis-section">
        <h2>Avis de l’équipe pédagogique pour la poursuite d’études après le BUT3</h2>
        <hr>
        <table>
            <tbody>
            <tr>
                <td rowspan="<?= sizeof($data['poursuitesAvis']) ?>">Pour l'étudiant</td>
                <td><?= htmlspecialchars($data['poursuitesAvis'][0][0]) ?></td>
                <td><strong><?= htmlspecialchars($data['poursuitesAvis'][0][1]) ?></strong></td>
            </tr>
            <?php foreach ($data['poursuitesAvis'] as $index => $poursuiteAvis) :?>
                <?php if ($index > 0): ?>
                    <tr>
                        <td><?= htmlspecialchars($poursuiteAvis[0]) ?></td>
                        <td><strong><?= htmlspecialchars($poursuiteAvis[1]) ?></strong></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Tableau des avis -->
    <table class="tableau-avis">
        <thead>
        <tr>
            <th>Nombre d'avis pour la promotion</th>
            <th></th>
            <?php $premiereCle = array_key_first($data["avisPromotion"]);
            foreach ($data['avisPromotion'][$premiereCle] as $avis => $valeur ) :?>
            <th><?= htmlspecialchars($avis) ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($data['avisPromotion'] as $parcours => $avisPromotion) :?>
        <tr>
            <td></td>
            <td><?= htmlspecialchars($parcours) ?></td>
            <?php foreach ($avisPromotion as $avis => $valeur ) :?>
            <td><?= $valeur ?></td>
            <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Signature -->
    <div class="signature">
        <p>Signature du Responsable des Poursuites d’études</p>
        <p>par délégation du chef de département</p>
    </div>
</div>
</body>
