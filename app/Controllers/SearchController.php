<?php
/**
 * API de recherche rapide pour l'admin
 * Endpoint: index.php?action=admin-search
 * 
 * Paramètres:
 * - q: Terme de recherche
 * - type: Type de recherche (commandes, clients, employes, vetements)
 */

namespace App\Controllers;

use App\Config\Database;

class SearchController extends BaseController {
    
    public function __construct() {
        parent::__construct();
        $this->checkLogin(['admin']);
    }
    
    /**
     * Recherche globale multi-critères
     */
    public function search() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['success' => false, 'error' => 'Méthode non autorisée']);
        }
        
        $q = trim($_GET['q'] ?? '');
        $type = trim($_GET['type'] ?? 'all');
        
        if (strlen($q) < 2) {
            return $this->jsonResponse(['success' => true, 'results' => [], 'message' => 'Au moins 2 caractères']);
        }
        
        $results = [];
        
        switch ($type) {
            case 'commandes':
                $results = $this->searchCommandes($q);
                break;
            case 'clients':
                $results = $this->searchClients($q);
                break;
            case 'employes':
                $results = $this->searchEmployes($q);
                break;
            case 'vetements':
                $results = $this->searchVetements($q);
                break;
            default:
                $results = array_merge(
                    $this->searchCommandes($q),
                    $this->searchClients($q),
                    $this->searchEmployes($q),
                    $this->searchVetements($q)
                );
        }
        
        return $this->jsonResponse([
            'success' => true,
            'query' => $q,
            'type' => $type,
            'count' => count($results),
            'results' => $results
        ]);
    }
    
    /**
     * Rechercher dans les commandes
     */
    private function searchCommandes($q) {
        $search = "%$q%";
        $sql = "
            SELECT 
                cs.id,
                CONCAT('#CMD-', LPAD(cs.id, 4, '0')) as numero,
                CONCAT(u.nom, ' ', u.prenom) as client_nom,
                cs.statut,
                cs.Montantfinal as montant,
                cs.dateDepot,
                'commande' as type
            FROM commande_service cs
            LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
            LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
            WHERE 
                cs.id LIKE :q
                OR u.nom LIKE :q
                OR u.prenom LIKE :q
                OR u.email LIKE :q
            ORDER BY cs.dateDepot DESC
            LIMIT 15
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => $search]);
        $results = $stmt->fetchAll();
        
        return array_map(function ($row) {
            return [
                'id' => $row['id'],
                'title' => $row['numero'] . ' - ' . htmlspecialchars($row['client_nom']),
                'subtitle' => 'Statut: ' . htmlspecialchars($row['statut']),
                'icon' => 'fa-clipboard-list',
                'color' => '#00B4D8',
                'link' => 'index.php?action=admin-commandes',
                'type' => 'Commande'
            ];
        }, $results);
    }
    
    /**
     * Rechercher dans les clients
     */
    private function searchClients($q) {
        $search = "%$q%";
        $sql = "
            SELECT 
                u.id,
                CONCAT(u.nom, ' ', u.prenom) as fullname,
                u.email,
                COUNT(cs.id) as nb_commandes,
                'client' as type
            FROM Utilisateur u
            LEFT JOIN commande_service cs ON cs.id_client = u.id
            WHERE 
                u.role = 'client'
                AND (
                    u.nom LIKE :q
                    OR u.prenom LIKE :q
                    OR u.email LIKE :q
                )
            GROUP BY u.id, u.nom, u.prenom, u.email
            ORDER BY nb_commandes DESC
            LIMIT 15
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => $search]);
        $results = $stmt->fetchAll();
        
        return array_map(function ($row) {
            return [
                'id' => $row['id'],
                'title' => htmlspecialchars($row['fullname']),
                'subtitle' => htmlspecialchars($row['email']) . ' (' . $row['nb_commandes'] . ' commandes)',
                'icon' => 'fa-user',
                'color' => '#2DC653',
                'link' => 'index.php?action=admin-clients',
                'type' => 'Client'
            ];
        }, $results);
    }
    
    /**
     * Rechercher dans les employés
     */
    private function searchEmployes($q) {
        $search = "%$q%";
        $sql = "
            SELECT 
                u.id,
                CONCAT(u.nom, ' ', u.prenom) as fullname,
                u.email,
                e.poste,
                COUNT(cs.id) as nb_commandes
            FROM Utilisateur u
            LEFT JOIN Employer e ON e.id_utilisateur = u.id
            LEFT JOIN commande_service cs ON cs.id_employer = u.id
            WHERE 
                u.role = 'employe'
                AND (
                    u.nom LIKE :q
                    OR u.prenom LIKE :q
                    OR u.email LIKE :q
                    OR e.poste LIKE :q
                )
            GROUP BY u.id, u.nom, u.prenom, u.email, e.poste
            ORDER BY nb_commandes DESC
            LIMIT 15
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => $search]);
        $results = $stmt->fetchAll();
        
        return array_map(function ($row) {
            return [
                'id' => $row['id'],
                'title' => htmlspecialchars($row['fullname']),
                'subtitle' => htmlspecialchars($row['poste'] ?? 'Employé') . ' (' . $row['nb_commandes'] . ' tâches)',
                'icon' => 'fa-user-tie',
                'color' => '#1E3A5F',
                'link' => 'index.php?action=admin-employes',
                'type' => 'Employé'
            ];
        }, $results);
    }
    
    /**
     * Rechercher dans les vêtements
     */
    private function searchVetements($q) {
        $search = "%$q%";
        $sql = "
            SELECT 
                id,
                type,
                categorie,
                couleur,
                taille
            FROM vetement
            WHERE 
                type LIKE :q
                OR categorie LIKE :q
                OR couleur LIKE :q
                OR taille LIKE :q
            ORDER BY type ASC
            LIMIT 15
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => $search]);
        $results = $stmt->fetchAll();
        
        return array_map(function ($row) {
            return [
                'id' => $row['id'],
                'title' => htmlspecialchars($row['type']),
                'subtitle' => htmlspecialchars(($row['categorie'] ?? '') . ' ' . ($row['couleur'] ?? '') . ' ' . ($row['taille'] ?? '')),
                'icon' => 'fa-tshirt',
                'color' => '#E9C46A',
                'link' => 'index.php?action=admin-vetements',
                'type' => 'Vêtement'
            ];
        }, $results);
    }
}
?>
