<?php

namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Modèle Vetement
 * Gère les vêtements disponibles au pressing
 */
class Vetement extends BaseModel {
    protected $table = 'Vetement';
    protected $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Récupérer tous les vêtements disponibles
     */
    public function getAll() {
        $sql = "SELECT id, type, description, categorie, couleur, taille FROM {$this->table} ORDER BY categorie, type";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un vêtement par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Grouper les vêtements par catégorie
     */
    public function getByCategory() {
        $sql = "SELECT categorie, COUNT(*) as count FROM {$this->table} GROUP BY categorie ORDER BY categorie";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les vêtements d'une catégorie
     */
    public function getByCategoryName($categorie) {
        $sql = "SELECT id, type, description, categorie, couleur, taille FROM {$this->table} WHERE categorie = :cat ORDER BY type";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['cat' => $categorie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
