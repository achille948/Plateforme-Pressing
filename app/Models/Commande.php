<?php

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

/**
 * Modèle Commande (CommandeService)
 * Gère les commandes du pressing
 */
class Commande extends BaseModel {
    protected $table = 'commande_service';
    protected $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Créer une nouvelle commande
     */
    public function create($id_client, $montant_total, $montant_final = null, $mode_livraison = 'collecte', $adresse = null, $quartier = null) {
        try {
            $this->db->beginTransaction();

            $montant_final = $montant_final ?? $montant_total;
            $now = date('Y-m-d H:i:s');
            $later = date('Y-m-d', strtotime('+3 days'));

            $sql = "INSERT INTO {$this->table} 
                    (id_client, montantTotal, Montantfinal, dateDepot, datePrevu, statut) 
                    VALUES (:id_client, :montant_total, :montant_final, :date_depot, :date_prevu, :statut)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':id_client' => $id_client,
                ':montant_total' => $montant_total,
                ':montant_final' => $montant_final,
                ':date_depot' => $now,
                ':date_prevu' => $later,
                ':statut' => 'En attente'
            ]);

            if (!$result) {
                throw new \Exception('Execute failed');
            }

            $id_commande = $this->db->lastInsertId();
            $this->db->commit();
            
            return $id_commande;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur création commande: " . $e->getMessage());
            return false;
        }
    }

    public function setReservationId($id_commande, $id_reservation) {
        $sql = "UPDATE {$this->table} SET id_reservation = :id_reservation WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_reservation' => $id_reservation, 'id' => $id_commande]);
    }

    /**
     * Ajouter un article à une commande
     */
    public function addArticle($id_commande, $id_vetement, $id_service, $quantite, $prix) {
        try {
            $sql = "INSERT INTO commande_contient_vetement 
                    (id_commande, id_vetement, id_service, quantite, prix_unitaire) 
                    VALUES (:id_cmd, :id_vet, :id_srv, :qte, :prix)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_cmd' => $id_commande,
                'id_vet' => $id_vetement,
                'id_srv' => $id_service,
                'qte' => $quantite,
                'prix' => $prix
            ]);

            return true;

        } catch (Exception $e) {
            error_log("Erreur ajout article: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer une commande par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les commandes d'un client
     */
    public function getByClient($id_client, $search = '') {
        $params = ['id_client' => $id_client];
        
        $sql = "SELECT DISTINCT c.* FROM {$this->table} c ";
        
        if (!empty(trim($search))) {
            $sql .= " LEFT JOIN commande_contient_vetement ccv ON c.id = ccv.id_commande ";
            $sql .= " LEFT JOIN vetement v ON ccv.id_vetement = v.id ";
            $sql .= " LEFT JOIN service s ON ccv.id_service = s.id ";
            $sql .= " WHERE c.id_client = :id_client ";
            
            $sql .= " AND (c.id LIKE :search ";
            $sql .= " OR c.statut LIKE :search ";
            $sql .= " OR v.type LIKE :search ";
            $sql .= " OR s.nom LIKE :search) ";
            
            $params['search'] = '%' . trim($search) . '%';
        } else {
            $sql .= " WHERE c.id_client = :id_client ";
        }
        
        $sql .= " ORDER BY c.dateDepot DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les articles d'une commande
     */
    public function getArticles($id_commande) {
        $sql = "SELECT ccv.*, v.type as nom_vetement, s.nom as nom_service 
                FROM commande_contient_vetement ccv
                JOIN vetement v ON ccv.id_vetement = v.id
                JOIN service s ON ccv.id_service = s.id
                WHERE ccv.id_commande = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id_commande]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mettre à jour le statut d'une commande
     */
    public function updateStatus($id_commande, $statut) {
        $sql = "UPDATE {$this->table} SET statut = :statut WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['statut' => $statut, 'id' => $id_commande]);
    }

    /**
     * Mettre à jour la réservation/livraison
     */
    public function updateDelivery($id_commande, $mode, $adresse, $quartier, $date_livraison = null) {
        $sql = "UPDATE {$this->table} 
                SET mode_livraison = :mode, adresse_livraison = :adresse, 
                    quartier_livraison = :quartier, date_livraison = :date
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'mode' => $mode,
            'adresse' => $adresse,
            'quartier' => $quartier,
            'date' => $date_livraison,
            'id' => $id_commande
        ]);
    }

    /**
     * Calculer le montant total d'une commande
     */
    public function calculateTotal($id_commande) {
        $sql = "SELECT SUM(quantite * prix_unitaire) as total 
                FROM commande_contient_vetement 
                WHERE id_commande = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id_commande]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['total'] ?? 0;
    }
}
