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
        }

        .PdfCreator .image-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .PdfCreator img {
            width: 200px;
            background-color: gray;
            display: inline-block;
        }

        .PdfCreator h1, .PdfCreator h2, .PdfCreator h3 {
            text-align: center;
            margin: 10px 0;
            color: #444;
        }

        .PdfCreator .info-section, .PdfCreator .avis-section {
            margin: 20px 0;
        }

        .PdfCreator .info-section table, .PdfCreator .avis-section table, .PdfCreator table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .PdfCreator .info-section table td,
        .PdfCreator .avis-section table td,
        .PdfCreator table th,
        .PdfCreator table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        .PdfCreator table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .PdfCreator tbody tr td:first-child {
        }

        .PdfCreator .avis-section td[rowspan] {
            text-align: center;
            vertical-align: middle;
        }

        .PdfCreator thead th {
            background-color: #f2f2f2;
        }

        .PdfCreator .signature {
            margin-top: 40px;
            text-align: right;
        }

        .PdfCreator .signature p {
            margin: 5px 0;
        }

        .PdfCreator table td {
            text-align: center;
        }

        .PdfCreator .info-section table td:first-child {
            width: 30%; /* Réduit la largeur de la première colonne */
            text-align: left; /* Optionnel : alignement à gauche pour le texte */
        }

        .PdfCreator .info-section table td:last-child {
            width: 70%; /* Augmente la largeur de la deuxième colonne */
        }
    </style>
</head>
<body>
<div class='PdfCreator'>
    <div class="image-container">
        <img src="<?= htmlspecialchars($data['cheminImage']) ?>" alt="Logo de l'Université de Montpellier ainsi que l'I.U.T Montpellier-Sète">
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
    <table>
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
