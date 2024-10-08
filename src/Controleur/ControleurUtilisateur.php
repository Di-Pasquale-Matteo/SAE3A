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

            // Noms de colonnes tout en retirant les colonnes doublons (merci Messaoui T_T)
            $nomsColonnes = array_unique([
                "etudid", "code_nip", "Rg", "Civ", "Nom", "Prénom", "Nom", "Abs", "Just", "Moy",
                "UE 1.1", "Bonus UE 1.1", "R1.01", "R1.02", "R1.10", "S1.01", "UE 1.2",
                "Bonus UE 1.2", "R1.01", "R1.03", "R1.04", "R1.06", "R1.07", "S1.02",
                "UE 1.3", "Bonus UE 1.3", "R1.03", "R1.04", "R1.10", "R1.11", "S1.03",
                "UE 1.4", "Bonus UE 1.4", "R1.05", "R1.06", "R1.09", "S1.04",
                "UE 1.5", "Bonus UE 1.5", "R1.02", "R1.08", "R1.11", "S1.05",
                "UE 1.6", "Bonus UE 1.6", "R1.02", "R1.08", "R1.09", "R1.10", "R1.11", "R1.12", "S1.06",
                "UEs", "Parcours", "groupes de TD", "Cursus", "Bac", "Spécialité", "Type Adm.", "Rang Adm."
            ]);

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip ligne header

                // Mapper les valeurs à leurs noms de colonnes correspondants
                $values = [];
                foreach ($nomsColonnes as $key => $colName) {
//                    echo "$key '$colName' $row[$key] ^\n"; // Pour du débug
                    // Vérifie si l'index existe dans $row avant d'affecter
                    if (isset($row[$key])) {
                        $values[$colName] = trim($row[$key]); // Trim pour nettoyer les valeurs
                    } else {
                        $values[$colName] = null; // Définit la valeur à null si l'index n'existe pas (même si ça arrive jamais muhahahhahahaaha)
                    }
                }

                // Vérifiez si la première colonne contient 'etudid' pour arrêter l'importation
                if ($values['etudid'] === 'etudid') {
                    echo "Bas du document: Je stop";
                    break;
                }

                //Swap les clés et valeurs pour qu'elles soient organisés dans un ordre plus lisible
                $orderedKeys = array_unique([
                    "etudid", "code_nip", "Rg", "Civ", "Nom", "Prénom", "Abs", "Just", "Moy",
                    "UE 1.1", "Bonus UE 1.1", "UE 1.2", "Bonus UE 1.2", "UE 1.3", "Bonus UE 1.3",
                    "UE 1.4", "Bonus UE 1.4", "UE 1.5", "Bonus UE 1.5", "UE 1.6", "Bonus UE 1.6",
                    "R1.01", "R1.02", "R1.03", "R1.04", "R1.05", "R1.06", "R1.07", "R1.08",
                    "R1.09", "R1.10", "R1.11", "R1.12",
                    "S1.01", "S1.02", "S1.03", "S1.04", "S1.05", "S1.06",
                    "UEs", "Parcours", "groupes de TD", "Cursus", "Bac", "Spécialité", "Type Adm.", "Rang Adm."
                ]);
                $valuesOrdered = [];
                foreach ($orderedKeys as $key) {
                    if (array_key_exists($key, $values)) {
                        $valuesOrdered[$key] = $values[$key];
                    }
                }


                // Insérer les valeurs dans la base de données
                self::insererDansBaseDeDonnees($valuesOrdered);
            }

            return true;
        } else {
            echo SimpleXLSX::parseError();
            return false;
        }
    }

    public static function insererDansBaseDeDonnees(array $values): void {
        $placeholders = join(", ", array_map(fn($col) => ":{$col}", array_keys($values)));

        $sql = "SELECT insererDonneesEtudiant ({$placeholders})";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

//        (new ControleurUtilisateur)->debugQuery($sql,$values);
//        print_r($values);

        // Exécute la requête avec les valeurs correspondantes
//        $pdoStatement->execute($values);

        // Pour débogage, affichez les valeurs
        echo "Insertion réussie.\n\n";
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

    function debugQuery($sql, $params) {
        echo "<p>$sql</p>\n";
        foreach ($params as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }
}