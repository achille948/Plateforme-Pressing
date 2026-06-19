<?php
namespace App\Controllers;

/**
 * Contrôleur des tableaux de bord
 */
class DashboardController extends BaseController {
    
    /**
     * Dashboard administrateur
     */
    public function admin() {
        $this->requireLogin();
        $this->checkAccess('admin');

        $user = $_SESSION['user'];
        $success = $this->getFlash('success');
        $error = $this->getFlash('error');

        $total_commandes = (int) $this->db->query("SELECT COUNT(*) FROM commande_service")->fetchColumn();
        $commandes_en_attente = (int) $this->db->query("SELECT COUNT(*) FROM commande_service WHERE statut IN ('Reçu', 'En attente')")->fetchColumn();
        $total_clients = (int) $this->db->query("SELECT COUNT(*) FROM Client")->fetchColumn();
        $revenus_total = (float) $this->db->query("SELECT COALESCE(SUM(Montantfinal), 0) FROM commande_service")->fetchColumn();
        $vetements_en_cours = (int) $this->db->query("SELECT COUNT(*) FROM commande_service WHERE statut NOT IN ('Prêt','Livré')")->fetchColumn();

        $sql = "SELECT cs.id, cs.dateDepot, cs.statut, cs.Montantfinal,
                       u.nom, u.prenom,
                       COALESCE(COUNT(ccv.id), 0) AS nombre_vetements
                FROM commande_service cs
                LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
                LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_contient_vetement ccv ON ccv.id_commande = cs.id
                GROUP BY cs.id, cs.dateDepot, cs.statut, cs.Montantfinal, u.nom, u.prenom
                ORDER BY cs.dateDepot DESC
                LIMIT 6";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $derniere_commandes = $stmt->fetchAll();

        $this->render('dashboards/admin', [
            'user' => $user,
            'success' => $success ? $success['message'] : null,
            'error' => $error ? $error['message'] : null,
            'total_commandes' => $total_commandes,
            'commandes_en_attente' => $commandes_en_attente,
            'total_clients' => $total_clients,
            'revenus_total' => $revenus_total,
            'vetements_en_cours' => $vetements_en_cours,
            'derniere_commandes' => $derniere_commandes,
        ]);
    }
    
    /**
     * Dashboard employé
     */
    public function employe() {
        $this->requireLogin();
        $this->checkAccess('employe');
        
        $user = $_SESSION['user'];
        $this->render('dashboards/employe', ['user' => $user]);
    }
    
    /**
     * Dashboard client
     */
    public function client() {
        $this->requireLogin();
        $this->checkAccess('client');

        $user = $_SESSION['user'];
        $idClient = (int) ($user['id'] ?? 0);

        $totalCommandes = (int) $this->db->query('SELECT COUNT(*) FROM commande_service WHERE id_client = ' . $idClient)->fetchColumn();
        $enAttente = (int) $this->db->query("SELECT COUNT(*) FROM commande_service WHERE id_client = $idClient AND statut IN ('Reçu','En attente')")->fetchColumn();
        $pret = (int) $this->db->query("SELECT COUNT(*) FROM commande_service WHERE id_client = $idClient AND statut = 'Prêt'")->fetchColumn();
        $depenses = (float) $this->db->query('SELECT COALESCE(SUM(Montantfinal), 0) FROM commande_service WHERE id_client = ' . $idClient)->fetchColumn();

        $commandes = $this->db->prepare('SELECT * FROM commande_service WHERE id_client = :id ORDER BY dateDepot DESC LIMIT 4');
        $commandes->execute(['id' => $idClient]);
        $commandes = $commandes->fetchAll();

        $this->render('dashboards/client', [
            'user' => $user,
            'totalCommandes' => $totalCommandes,
            'enAttente' => $enAttente,
            'pret' => $pret,
            'depenses' => $depenses,
            'commandes' => $commandes,
        ]);
    }

    /**
     * Mark all notifications as read for the logged-in user
     */
    public function markNotificationsRead() {
        if ($this->isLoggedIn() && isset($_SESSION['user']['id'])) {
            $stmt = $this->db->prepare("UPDATE notification SET lu = 1 WHERE id_utilisateur = ?");
            $stmt->execute([$_SESSION['user']['id']]);
            return $this->jsonResponse(['success' => true]);
        }
        return $this->jsonResponse(['success' => false, 'message' => 'Non connecté']);
    }
}
