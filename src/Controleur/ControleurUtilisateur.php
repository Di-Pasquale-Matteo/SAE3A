<?php
namespace App\Jicursum\Controleur;

//use Shuchkin\SimpleXLSX;

use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use Shuchkin\SimpleXLSX;

class ControleurUtilisateur
{

    public static function afficherAccueil(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil",
            "cheminCorpsVue" => "accueil.php",
            "message" => $message,
        ]);
    }

    public static function afficherImporterNotes(String $message = "") : void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php",
            "message" => $message
        ]);
    }

    public static function importerFichierNotes(): void {
        $message = "";
        if (!isset($_POST['submit'])) {
            $message = "Aucun fichier n'a été sélectionné.";
        } else {
            //$_FILES est une variable globale pour gérer les fichiers uploadés via un HTML form
            $file = $_FILES['file'];

            // Extraire l'extension du fichier
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // Définir les extensions autorisées
            $allowed = array('xlsx', 'xls');

            // Vérifier si l'extension est autorisée
            if (!in_array($fileExt, $allowed)) {
                $message =  "Vous ne pouvez importer que des fichiers XLXS ou XLS.";
            } else if ($file['error'] !== 0) {
                $message =  "Erreur lors de l'importation du fichier.";
            } else if ($file['size'] > 5 * 1024 * 1024) { // Limiter à 5MB
                $message =  "Le fichier est trop volumineux.";
            } else {
                // Créer un nom unique pour le fichier et définir le chemin d'upload
                $fileNewName = uniqid('', true) . "." . $fileExt;
                $fileDestination = $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $fileNewName;

                // Déplacer le fichier vers le dossier de destination
                if (!is_dir($_SERVER['DOCUMENT_ROOT'] . '/uploads/')) {
                    mkdir($_SERVER['DOCUMENT_ROOT'] . '/uploads', 0755, true);
                }

                move_uploaded_file($file['tmp_name'], $fileDestination);
                $message =  "Fichier importé avec succès!";

                if (!self::traiterExcel($fileDestination)) {
                    $message = "Impossible de traiter le fichier Excel.";
                }
            }
        }

        self::afficherImporterNotes($message);
    }

    public static function traiterExcel(string $filePath): bool {
        if ($spreadsheet = SimpleXLSX::parse($filePath)) {
            $rows = $spreadsheet->rows();

            // Noms de colonnes extraits de l'en-tête fourni
            $nomsColonnes = [
                "etudid", "code_nip", "Rg", "Civ", "Nom", "Prénom", "Nom", "Abs", "Just", "Moy",
                "UE 1.1", "Bonus UE 1.1", "R1.01", "R1.02", "R1.10", "S1.01", "UE 1.2",
                "Bonus UE 1.2", "R1.01", "R1.03", "R1.04", "R1.06", "R1.07", "S1.02",
                "UE 1.3", "Bonus UE 1.3", "R1.03", "R1.04", "R1.10", "R1.11", "S1.03",
                "UE 1.4", "Bonus UE 1.4", "R1.05", "R1.06", "R1.09", "S1.04",
                "UE 1.5", "Bonus UE 1.5", "R1.02", "R1.08", "R1.11", "S1.05",
                "UE 1.6", "Bonus UE 1.6", "R1.02", "R1.08", "R1.09", "R1.10", "R1.11", "R1.12", "S1.06",
                "UEs", "Parcours", "groupes de TD", "Cursus", "Bac", "Spécialité", "Type Adm.", "Rg. Adm."
            ];

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip ligne header

                $values = [];
                foreach ($nomsColonnes as $key => $colName) {
                    // Vérifie si l'index existe dans $row avant d'affecter
                    if (isset($row[$key])) {
                        $values[$colName] = trim($row[$key]); // Trim pour nettoyer les valeurs
                    } else {
                        $values[$colName] = null; // Définit la valeur à null si l'index n'existe pas
                    }
                }

                // Vérifiez si la première colonne contient 'etudid' pour arrêter l'importation
                if ($values['etudid'] === 'etudid') {
                    echo "Bas du document: Je stop";
                    break;
                }

                // Insérer les valeurs dans la base de données
                self::insererDansBaseDeDonnees($values);
            }

            return true;
        } else {
            echo SimpleXLSX::parseError();
            return false;
        }
    }
    /*public static function traiterExcel(string $filePath): bool {
        if ($spreadsheet = SimpleXLSX::parse($filePath)) { // Load le fichier
            $rows = $spreadsheet->rows(); // Récupérer toutes les lignes

            // Initialisation des colonnes uniques
            $uniqueColumns = [];

            // Extraire les noms de colonnes de la première ligne
            foreach ($rows[0] as $columnName) {
                // Normaliser le nom de la colonne
                $normalizedColumnName = trim($columnName);
                if (!in_array($normalizedColumnName, $uniqueColumns)) {
                    $uniqueColumns[] = $normalizedColumnName; // Ajouter seulement si ce n'est pas un doublon
                }
            }

            foreach ($rows as $index => $row) { // Loop toutes les lignes
                if ($index === 0) continue; // Skip ligne header

                if ($row[0] == 'etudid') { // L'entête se répète à la fin des notes : on arrête ici
                    echo "Bas du document: Je stop";
                    break;
                }
                echo "<p>";
                print_r($row);
                echo "</p>\n";

                self::insererDansBaseDeDonnees($row, $uniqueColumns);
            }

            return true;
        } else {
            echo SimpleXLSX::parseError();
            return false;
        }
    }*/

    public static function insererDansBaseDeDonnees(array $row, array $nomsColonnes): void {
        // Noms de colonnes uniques après suppression des doublons
        $nomsColonnes = [
            "etudid",
            "code_nip",
            "Rg",
            "Civ",
            "Nom",
            "Prénom",
            "Abs",
            "Just",
            "Moy",
            "UE1_1",
            "Bonus_UE1_1",
            "R1_01",
            "R1_02",
            "R1_10",
            "S1_01",
            "UE1_2",
            "Bonus_UE1_2",
            "R1_03",
            "R1_04",
            "R1_06",
            "R1_07",
            "S1_02",
            "UE1_3",
            "Bonus_UE1_3",
            "R1_11",
            "S1_03",
            "UE1_4",
            "Bonus_UE1_4",
            "R1_05",
            "R1_09",
            "S1_04",
            "UE1_5",
            "Bonus_UE1_5",
            "R1_02",
            "R1_08",
            "S1_05",
            "UE1_6",
            "Bonus_UE1_6",
            "R1_12",
            "S1_06",
            "UEs",
            "Parcours",
            "groupes_TD",
            "Cursus",
            "Bac",
            "Spécialité",
            "Type_Adm",
            "Rg_Adm"
        ];

        // Suppression des doublons dans $nomsColonnes
        $nomsColonnes = array_unique($nomsColonnes);

        $placeholders = join(", ", array_map(fn($col) => ":{$col}", $nomsColonnes));

        $sql = "SELECT insererDonneesEtudiant ({$placeholders})";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        // Mappage des valeurs
        $values = [];
        foreach ($nomsColonnes as $index => $colonne) {
            $values[$colonne] = isset($row[$index]) ? $row[$index] : null; // Assurez-vous que l'index existe
        }

        print_r($values);
        echo "oe";
    }



    public static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    public static function afficherErreur(string $messageErreur = ""): void
    {
        self::afficherVue("vueGenerale.php", [
            "messageErreur" => $messageErreur,
            "titre" => "Erreur",
            "cheminCorpsVue" => "erreur.php"
        ]);
    }

    public static function afficherListe(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "message" => $message,
        ]);
    }
}