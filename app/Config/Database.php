<?php
namespace App\Config;

use PDO;
use PDOException;

/**
 * Singleton de connexion à la base de données
 */
class Database {
    
    private static $instance = null;
    
    private function __construct() {}
    
    public static function getConnection() {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    "mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME . ";charset=" . Config::DB_CHARSET,
                    Config::DB_USER,
                    Config::DB_PASSWORD,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                error_log("Erreur de connexion BD: " . $e->getMessage());
                die("Erreur de connexion à la base de données.");
            }
        }
        return self::$instance;
    }
    
    // Empêcher le clonage
    private function __clone() {}
    
    // Empêcher la désérialisation
    public function __wakeup() {
        throw new \Exception("Impossible de désérialiser Database");
    }
}
