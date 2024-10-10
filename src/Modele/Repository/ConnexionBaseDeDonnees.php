<?php
namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Configuration\ConfigurationBaseDeDonnees;
use PDO;
use PDOException;

class ConnexionBaseDeDonnees{
    private static ?ConnexionBaseDeDonnees $instance = null;

    private PDO $pdo;


    private function __construct()
    {
        try {
            $nomHote = ConfigurationBaseDeDonnees::getNomHote();
            $port = ConfigurationBaseDeDonnees::getPort();
            $nomBaseDeDonnees = ConfigurationBaseDeDonnees::getNomBaseDeDonnees();
            $login = ConfigurationBaseDeDonnees::getLogin();
            $motDePasse = ConfigurationBaseDeDonnees::getPassword();

            // Connexion à la base de données
            $this->pdo = new PDO("mysql:host=$nomHote;port=$port;dbname=$nomBaseDeDonnees", $login, $motDePasse,
                array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));

            // On active le mode d'affichage des erreurs, et le lancement d'exception en cas d'erreur
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//            echo "Connexion réussie à la base de données."; // Log de succès
        } catch (PDOException $e) {
            // Log d'erreur
            echo "Erreur de connexion : " . $e->getMessage();
            exit(); // Arrête l'exécution du script
        }
    }

    public static function getPdo(): PDO
    {
        return ConnexionBaseDeDonnees::getInstance()->pdo;
    }

    // getInstance s'assure que le constructeur ne sera
    // appelé qu'une seule fois.
    // L'unique instance crée est stockée dans l'attribut $instance
    private static function getInstance() : ConnexionBaseDeDonnees {
        // L'attribut statique $instance s'obtient avec la syntaxe ConnexionBaseDeDonnees::$instance
        if (is_null(ConnexionBaseDeDonnees::$instance))
            // Appel du constructeur
            ConnexionBaseDeDonnees::$instance = new ConnexionBaseDeDonnees();
        return ConnexionBaseDeDonnees::$instance;
    }


}