<?php

namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Modèle Service
 * Gère les services de pressing (lavage, repassage, retouche, etc.)
 */
class Service extends BaseModel {
    protected $table = 'service';
    protected $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Récupérer tous les services
     */
    public function getAll() {
        $sql = "SELECT id, nom, description, prix_base FROM {$this->table} ORDER BY nom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un service par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Grouper les services par catégorie
     */
    public function getGrouped() {
        $sql = "SELECT DISTINCT categorie FROM {$this->table} ORDER BY categorie";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les services d'une catégorie
     */
    public function getByCategory($categorie) {
        $sql = "SELECT id, nom, description, prix_base FROM {$this->table} 
                WHERE categorie = :cat ORDER BY nom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['cat' => $categorie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer le prix d'un service
     */
    public function getPrice($id) {
        $sql = "SELECT prix_base FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['prix_base'] ?? 0;
    }
}
