<?php

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

/**
 * Modèle Reservation
 * Gère les réservations de livraison/collecte
 */
class Reservation extends BaseModel {
    protected $table = 'reservation';
    protected $db;

    const MODE_COLLECTE = 'collecte';
    const MODE_DEPOT = 'depot';

    const STATUS_PENDING = 'En attente';
    const STATUS_CONFIRMED = 'Confirmée';
    const STATUS_COMPLETED = 'Complétée';
    const STATUS_CANCELLED = 'Annulée';

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Créer une réservation
     */
    public function create(
        $id_commande,
        $mode,
        $adresse,
        $quartier,
        $date_reservation,
        $type_service,
        $is_express,
        $frais_livraison,
        $frais_service,
        $methode_paiement,
        $paiement_initial,
        $paiement_restant,
        $livraison_demandee,
        $adresse_livraison,
        $quartier_livraison,
        $notes = null
    ) {
        try {
            $sql = "INSERT INTO {$this->table} 
                    (id_commande, mode_livraison, adresse, quartier, date_reservation, type_service, is_express, frais_livraison, frais_service, mode_paiement, paiement_initial, paiement_restant, livraison_demandee, adresse_livraison, quartier_livraison, statut, notes, date_creation)
                    VALUES (:id_cmd, :mode, :adresse, :quartier, :date, :type_service, :is_express, :frais_livraison, :frais_service, :methode_paiement, :paiement_initial, :paiement_restant, :livraison_demandee, :adresse_livraison, :quartier_livraison, :statut, :notes, NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_cmd' => $id_commande,
                'mode' => $mode,
                'adresse' => $adresse,
                'quartier' => $quartier,
                'date' => $date_reservation,
                'type_service' => $type_service,
                'is_express' => $is_express,
                'frais_livraison' => $frais_livraison,
                'frais_service' => $frais_service,
                'methode_paiement' => $methode_paiement,
                'paiement_initial' => $paiement_initial,
                'paiement_restant' => $paiement_restant,
                'livraison_demandee' => $livraison_demandee,
                'adresse_livraison' => $adresse_livraison,
                'quartier_livraison' => $quartier_livraison,
                'statut' => self::STATUS_PENDING,
                'notes' => $notes
            ]);

            return $this->db->lastInsertId();

        } catch (Exception $e) {
            error_log("Erreur création réservation: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer une réservation par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer une réservation par commande
     */
    public function getByCommande($id_commande) {
        $sql = "SELECT * FROM {$this->table} WHERE id_commande = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id_commande]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mettre à jour le statut
     */
    public function updateStatus($id_reservation, $statut) {
        $sql = "UPDATE {$this->table} SET statut = :statut WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['statut' => $statut, 'id' => $id_reservation]);
    }

    /**
     * Confirmer une réservation
     */
    public function confirm($id_reservation) {
        return $this->updateStatus($id_reservation, self::STATUS_CONFIRMED);
    }

    /**
     * Récupérer les réservations d'un client
     */
    public function getByClient($id_client) {
        $sql = "SELECT r.* FROM {$this->table} r
                JOIN commande_service cs ON r.id_commande = cs.id
                WHERE cs.id_client = :id
                ORDER BY r.date_reservation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id_client]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
