<?php

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

/**
 * Modèle Paiement
 * Gère les paiements des commandes
 */
class Paiement extends BaseModel {
    protected $table = 'paiement';
    protected $db;

    const PAYMENT_MOBILE = 'mobile_money';
    const PAYMENT_CARD = 'carte_bancaire';
    const PAYMENT_CASH = 'especes';

    const STATUS_PENDING = 'En attente';
    const STATUS_COMPLETED = 'Complétée';
    const STATUS_FAILED = 'Échouée';

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Créer un paiement
     */
    public function create($id_commande, $montant, $methode, $reference = null) {
        try {
            $sql = "INSERT INTO {$this->table} 
                    (id_commande, montant, methode_paiement, statut, date_paiement, reference)
                    VALUES (:id_cmd, :montant, :methode, :statut, NOW(), :ref)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_cmd' => $id_commande,
                'montant' => $montant,
                'methode' => $methode,
                'statut' => self::STATUS_PENDING,
                'ref' => $reference
            ]);

            return $this->db->lastInsertId();

        } catch (Exception $e) {
            error_log("Erreur création paiement: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer un paiement par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer le paiement d'une commande
     */
    public function getByCommande($id_commande) {
        $sql = "SELECT * FROM {$this->table} WHERE id_commande = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id_commande]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mettre à jour le statut du paiement
     */
    public function updateStatus($id_paiement, $statut) {
        $sql = "UPDATE {$this->table} SET statut = :statut WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['statut' => $statut, 'id' => $id_paiement]);
    }

    /**
     * Marquer un paiement comme complété
     */
    public function markAsCompleted($id_paiement) {
        return $this->updateStatus($id_paiement, self::STATUS_COMPLETED);
    }

    /**
     * Vérifier si un paiement est complété
     */
    public function isCompleted($id_paiement) {
        $payment = $this->getById($id_paiement);
        return $payment && $payment['statut'] === self::STATUS_COMPLETED;
    }
}
