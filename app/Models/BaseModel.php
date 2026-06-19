<?php
namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Modèle de base - Tous les modèles doivent hériter de celui-ci
 */
abstract class BaseModel {
    
    protected $db;
    protected $table;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Récupérer tous les enregistrements
     */
    public function findAll($limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer par ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Compter les enregistrements
     */
    public function count() {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch()['count'];
    }
    
    /**
     * Exécuter une requête personnalisée
     */
    protected function execute($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
