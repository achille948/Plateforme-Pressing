<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Vetement;
use App\Models\Commande;
use App\Models\Service;
use App\Models\Paiement;
use App\Models\Reservation;

/**
 * Contrôleur des Commandes
 * Gère toutes les étapes du processus de commande
 */
class OrderController extends BaseController {
    
    protected $vetementModel;
    protected $commandeModel;
    protected $serviceModel;
    protected $paiementModel;
    protected $reservationModel;

    public function __construct() {
        parent::__construct();
        $this->checkLogin(['client']);
        $this->vetementModel = new Vetement();
        $this->commandeModel = new Commande();
        $this->serviceModel = new Service();
        $this->paiementModel = new Paiement();
        $this->reservationModel = new Reservation();
    }

    /**
     * ÉTAPE 1 : Afficher les articles disponibles
     */
    public function selectArticles() {
        $user = $_SESSION['user'];
        $vetements = $this->vetementModel->getAll();
        $services = $this->serviceModel->getAll();
        
        // Récupérer le panier de la session s'il existe
        $panier = $_SESSION['panier'] ?? [];
        
        $data = [
            'user' => $user,
            'vetements' => $vetements,
            'services' => $services,
            'panier' => $panier,
            'total_articles' => count($panier)
        ];

        return $this->render('order/nouvelle-commande', $data);
    }

    /**
     * Ajouter un article au panier (AJAX)
     */
    public function addToCart() {
        header('Content-Type: application/json');

        if (!isset($_POST['id_vetement']) || !isset($_POST['id_service'])) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            exit;
        }

        $id_vetement = (int)$_POST['id_vetement'];
        $id_service = (int)$_POST['id_service'];
        $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;

        // Récupérer le prix du service
        $prix = $this->serviceModel->getPrice($id_service);
        
        if (!$prix) {
            echo json_encode(['success' => false, 'message' => 'Service introuvable']);
            exit;
        }

        // Initialiser le panier si absent
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        // Créer un ID unique pour l'article+service
        $item_id = $id_vetement . '_' . $id_service;

        // Ajouter ou mettre à jour la quantité
        if (isset($_SESSION['panier'][$item_id])) {
            $_SESSION['panier'][$item_id]['quantite'] += $quantite;
        } else {
            $vetement = $this->vetementModel->getById($id_vetement);
            $service = $this->serviceModel->getById($id_service);
            $_SESSION['panier'][$item_id] = [
                'id_vetement' => $id_vetement,
                'id_service' => $id_service,
                'nom_vetement' => $vetement['type'],
                'nom_service' => $service['nom'],
                'prix' => $prix,
                'quantite' => $quantite
            ];
        }

        // Calculer le total
        $total = $this->calculateCartTotal();

        echo json_encode([
            'success' => true,
            'message' => 'Article ajouté au panier',
            'total_articles' => count($_SESSION['panier']),
            'total' => $total
        ]);
        exit;
    }

    /**
     * Retirer un article du panier
     */
    public function removeFromCart() {
        header('Content-Type: application/json');

        if (!isset($_POST['item_id'])) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            exit;
        }

        $item_id = $_POST['item_id'];

        if (isset($_SESSION['panier'][$item_id])) {
            unset($_SESSION['panier'][$item_id]);
        }

        $total = $this->calculateCartTotal();

        echo json_encode([
            'success' => true,
            'total_articles' => count($_SESSION['panier']),
            'total' => $total
        ]);
        exit;
    }

    /**
     * ÉTAPE 2 : Afficher le résumé de la commande
     */
    public function summary() {
        $user = $_SESSION['user'];

        if (empty($_SESSION['panier'])) {
            return $this->redirect('index.php?action=nouvelle-commande', 'Sélectionnez d\'abord des articles');
        }

        $panier = $_SESSION['panier'];
        $total = $this->calculateCartTotal();

        $data = [
            'user' => $user,
            'panier' => $panier,
            'total' => $total
        ];

        return $this->render('order/resume-commande', $data);
    }

    /**
     * ÉTAPE 3 : Afficher le choix de livraison
     */
    public function delivery() {
        $user = $_SESSION['user'];

        if (empty($_SESSION['panier'])) {
            return $this->redirect('index.php?action=nouvelle-commande');
        }

        $summary = $this->calculateOrderTotals();

        $data = [
            'user' => $user,
            'total' => $summary['subtotal'],
            'frais_service' => $summary['frais_service'],
            'frais_livraison' => $summary['frais_livraison'],
            'grand_total' => $summary['grand_total'],
            'mode_livraison' => $_SESSION['mode_livraison'] ?? 'collecte',
            'type_service' => $_SESSION['type_service'] ?? 'classique',
            'is_express' => $_SESSION['is_express'] ?? false,
            'adresse_livraison' => $_SESSION['adresse_livraison'] ?? '',
            'quartier_livraison' => $_SESSION['quartier_livraison'] ?? '',
            'date_livraison' => $_SESSION['date_livraison'] ?? ''
        ];

        return $this->render('order/choix-livraison', $data);
    }

    /**
     * Mettre à jour la livraison
     */
    public function updateDelivery() {
        header('Content-Type: application/json');

        if (!isset($_POST['mode']) || !isset($_POST['type_service'])) {
            echo json_encode(['success' => false, 'message' => 'Données de livraison manquantes']);
            exit;
        }

        $mode = trim($_POST['mode']);
        $type_service = trim($_POST['type_service']);
        $is_express = $type_service === 'express' ? 1 : 0;
        $mode_livraison = in_array($mode, ['collecte', 'livraison']) ? $mode : 'collecte';

        $_SESSION['mode_livraison'] = $mode_livraison;
        $_SESSION['type_service'] = $type_service;
        $_SESSION['is_express'] = $is_express;
        $_SESSION['adresse_livraison'] = $mode_livraison === 'livraison' ? ($_POST['adresse'] ?? null) : null;
        $_SESSION['quartier_livraison'] = $mode_livraison === 'livraison' ? ($_POST['quartier'] ?? null) : null;
        $_SESSION['date_livraison'] = $mode_livraison === 'livraison' ? ($_POST['date'] ?? null) : null;

        $summary = $this->calculateOrderTotals();

        $_SESSION['frais_service'] = $summary['frais_service'];
        $_SESSION['frais_livraison'] = $summary['frais_livraison'];
        $_SESSION['grand_total'] = $summary['grand_total'];

        echo json_encode(['success' => true, 'summary' => $summary]);
        exit;
    }

    /**
     * ÉTAPE 4 : Afficher le paiement
     */
    public function payment() {
        $user = $_SESSION['user'];

        if (empty($_SESSION['panier'])) {
            return $this->redirect('index.php?action=nouvelle-commande');
        }

        $summary = $this->calculateOrderTotals();
        $mode = $_SESSION['mode_livraison'] ?? 'collecte';
        $grand_total = $summary['grand_total'];

        $methode_paiement = $_SESSION['methode_paiement'] ?? 'momo';
        if (!in_array($methode_paiement, ['momo', 'om'])) {
            $methode_paiement = 'momo';
            $_SESSION['methode_paiement'] = $methode_paiement;
        }

        // Recalculer après avoir défini la méthode par défaut (pour les frais de 2%)
        $summary = $this->calculateOrderTotals();
        $grand_total = $summary['grand_total'];

        $data = [
            'user' => $user,
            'subtotal' => $summary['subtotal'],
            'frais_service' => $summary['frais_service'],
            'frais_livraison' => $summary['frais_livraison'],
            'frais_paiement' => $summary['frais_paiement'] ?? 0,
            'grand_total' => $grand_total,
            'mode_livraison' => $mode,
            'payment_choice' => $_SESSION['payment_choice'] ?? null,
            'payment_amount' => $_SESSION['payment_amount'] ?? 0,
            'payment_restant' => $_SESSION['payment_restant'] ?? $grand_total,
            'methode_paiement' => $methode_paiement
        ];

        return $this->render('order/paiement-commande', $data);
    }

    /**
     * Mettre à jour la méthode de paiement
     */
    public function updatePayment() {
        header('Content-Type: application/json');

        if (!isset($_POST['methode']) || !isset($_POST['payment_choice'])) {
            echo json_encode(['success' => false, 'message' => 'Données de paiement manquantes']);
            exit;
        }

        $_SESSION['methode_paiement'] = trim($_POST['methode']);
        $_SESSION['payment_choice'] = trim($_POST['payment_choice']);
        
        if (isset($_POST['partial_amount'])) {
            $_SESSION['payment_amount'] = (float)$_POST['partial_amount'];
        }

        $summary = $this->calculateOrderTotals();
        $grand_total = $summary['grand_total'];
        $choice = $_SESSION['payment_choice'];
        $amount = 0;

        if ($choice === 'partial') {
            $amount = $_SESSION['payment_amount'] ?? 1000;
            if ($amount < 1000) {
                 echo json_encode(['success' => false, 'message' => 'L\'acompte minimum est de 1000 FCFA.']);
                 exit;
            }
            if ($amount > $grand_total) {
                $amount = $grand_total;
            }
        } else {
            // By default, if 'total', we assume they pay the full amount
            $amount = $grand_total;
        }

        $_SESSION['payment_amount'] = $amount;
        $_SESSION['payment_restant'] = max(0, $grand_total - $amount);

        echo json_encode([
            'success' => true, 
            'amount' => $amount, 
            'remaining' => $_SESSION['payment_restant'], 
            'grand_total' => $grand_total,
            'frais_paiement' => $summary['frais_paiement'] ?? 0
        ]);
        exit;
    }

    /**
     * ÉTAPE 5 : Confirmer et créer la commande
     */
    public function confirm() {
        header('Content-Type: application/json');

        try {
            if (empty($_SESSION['panier'])) {
                throw new \Exception('Le panier est vide');
            }

            $user = $_SESSION['user'];
            $summary = $this->calculateOrderTotals();
            $subtotal = $summary['subtotal'];
            $grand_total = $summary['grand_total'];
            $mode_livraison = $_SESSION['mode_livraison'] ?? 'collecte';
            $type_service = $_SESSION['type_service'] ?? 'classique';
            $is_express = $_SESSION['is_express'] ?? 0;
            $adresse = $_SESSION['adresse_livraison'] ?? null;
            $quartier = $_SESSION['quartier_livraison'] ?? null;
            $date_livraison = $_SESSION['date_livraison'] ?? null;
            $payment_choice = $_SESSION['payment_choice'] ?? 'total_after';
            $payment_amount = $_SESSION['payment_amount'] ?? 0;
            $payment_restant = $_SESSION['payment_restant'] ?? ($grand_total - $payment_amount);

            $id_commande = $this->commandeModel->create(
                $user['id'],
                $subtotal,
                $grand_total,
                $mode_livraison,
                $adresse,
                $quartier
            );

            if (!$id_commande) {
                throw new \Exception('Erreur lors de la création de la commande');
            }

            // Ajouter les articles à la commande
            foreach ($_SESSION['panier'] as $item) {
                $this->commandeModel->addArticle(
                    $id_commande,
                    $item['id_vetement'],
                    $item['id_service'],
                    $item['quantite'],
                    $item['prix']
                );
            }

            // Créer la réservation
            $id_reservation = $this->reservationModel->create(
                $id_commande,
                $mode_livraison,
                $adresse,
                $quartier,
                $date_livraison,
                $type_service,
                $is_express,
                $summary['frais_livraison'],
                $summary['frais_service'],
                $_SESSION['methode_paiement'] ?? 'mobile_money',
                $payment_amount,
                $payment_restant,
                $mode_livraison === 'livraison' ? 1 : 0,
                $adresse,
                $quartier
            );

            if ($id_reservation) {
                $this->commandeModel->setReservationId($id_commande, $id_reservation);
            }

            if ($payment_amount > 0) {
                $this->paiementModel->create(
                    $id_commande,
                    $payment_amount,
                    $_SESSION['methode_paiement'] ?? 'mobile_money'
                );
            }

            unset($_SESSION['panier']);
            unset($_SESSION['mode_livraison']);
            unset($_SESSION['adresse_livraison']);
            unset($_SESSION['quartier_livraison']);
            unset($_SESSION['date_livraison']);
            unset($_SESSION['type_service']);
            unset($_SESSION['is_express']);
            unset($_SESSION['frais_service']);
            unset($_SESSION['frais_livraison']);
            unset($_SESSION['grand_total']);
            unset($_SESSION['payment_choice']);
            unset($_SESSION['payment_amount']);
            unset($_SESSION['payment_restant']);

            echo json_encode([
                'success' => true,
                'id_commande' => $id_commande,
                'redirect' => 'index.php?action=confirmation-commande&id=' . $id_commande
            ]);

        } catch (\Exception $e) {
            error_log("DEBUG: Exception dans confirm(): " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }

        exit;
    }

    /**
     * ÉTAPE 5 : Afficher la confirmation
     */
    public function confirmation() {
        $user = $_SESSION['user'];

        if (!isset($_GET['id'])) {
            return $this->redirect('index.php?action=tableau-client');
        }

        $id_commande = (int)$_GET['id'];
        $commande = $this->commandeModel->getById($id_commande);

        if (!$commande || $commande['id_client'] != $user['id']) {
            return $this->redirect('index.php?action=tableau-client', 'Commande non trouvée');
        }

        $articles = $this->commandeModel->getArticles($id_commande);
        $reservation = $this->reservationModel->getByCommande($id_commande);

        $data = [
            'user' => $user,
            'commande' => $commande,
            'articles' => $articles,
            'total' => $this->commandeModel->calculateTotal($id_commande),
            'reservation' => $reservation,
            'mode_livraison' => $reservation['mode_livraison'] ?? $reservation['mode'] ?? 'collecte',
            'adresse_livraison' => $reservation['adresse_livraison'] ?? $reservation['adresse'] ?? null,
            'quartier_livraison' => $reservation['quartier_livraison'] ?? $reservation['quartier'] ?? null,
            'type_service' => $reservation['type_service'] ?? 'classique',
            'is_express' => $reservation['is_express'] ?? 0,
            'methode_paiement' => $reservation['mode_paiement'] ?? ($_SESSION['methode_paiement'] ?? 'non précisé'),
            'paiement_initial' => $reservation['paiement_initial'] ?? 0,
            'paiement_restant' => $reservation['paiement_restant'] ?? 0,
        ];

        return $this->render('order/confirmation-commande', $data);
    }

    /**
     * Afficher le suivi de commande
     */
    public function track() {
        $user = $_SESSION['user'];

        if (!isset($_GET['id'])) {
            return $this->redirect('index.php?action=historique-commandes');
        }

        $id_commande = (int)$_GET['id'];
        $commande = $this->commandeModel->getById($id_commande);

        if (!$commande || $commande['id_client'] != $user['id']) {
            return $this->redirect('index.php?action=historique-commandes', 'Commande non trouvée');
        }

        $articles = $this->commandeModel->getArticles($id_commande);
        $reservation = $this->reservationModel->getByCommande($id_commande);
        $total = $this->commandeModel->calculateTotal($id_commande);

        $data = [
            'user' => $user,
            'commande' => $commande,
            'articles' => $articles,
            'reservation' => $reservation,
            'total' => $total,
            'mode_livraison' => $reservation['mode'] ?? $commande['mode_livraison'] ?? 'collecte',
            'adresse_livraison' => $reservation['adresse'] ?? $commande['adresse_livraison'] ?? null,
            'quartier_livraison' => $reservation['quartier'] ?? $commande['quartier_livraison'] ?? null,
            'date_commande' => $commande['dateDepot'] ?? $commande['date_commande'] ?? null,
        ];

        return $this->render('order/suivi-commande', $data);
    }

    /**
     * Afficher l'historique des commandes
     */
    public function history() {
        $user = $_SESSION['user'];
        $search = $_GET['search'] ?? '';

        $commandes = $this->commandeModel->getByClient($user['id'], $search);

        $data = [
            'user' => $user,
            'commandes' => $commandes,
            'search' => $search
        ];

        return $this->render('order/historique-commandes', $data);
    }

    public function cancel() {
        $user = $_SESSION['user'] ?? [];
        $id = (int) ($_POST['id'] ?? 0);

        if (!$id) {
            return $this->redirect('index.php?action=order-history', 'Commande introuvable', 'danger');
        }

        $commande = $this->commandeModel->getById($id);
        if (!$commande || (int) $commande['id_client'] !== (int) ($user['id'] ?? 0)) {
            return $this->redirect('index.php?action=order-history', 'Commande non autorisée', 'danger');
        }

        $status = strtolower($commande['statut'] ?? '');
        if (!in_array($status, ['reçu', 'en attente', 'attente'])) {
            return $this->redirect('index.php?action=order-history', 'Cette commande ne peut plus être annulée', 'warning');
        }

        try {
            $this->db->beginTransaction();
            $this->db->prepare('DELETE FROM paiement WHERE id_commande = :id')->execute(['id' => $id]);
            $this->db->prepare('DELETE FROM commande_contient_vetement WHERE id_commande = :id')->execute(['id' => $id]);
            $this->db->prepare('DELETE FROM reservation WHERE id_commande = :id')->execute(['id' => $id]);
            $this->db->prepare('DELETE FROM commande_service WHERE id = :id')->execute(['id' => $id]);
            $this->db->commit();
            return $this->redirect('index.php?action=historique-commandes', 'Commande supprimée avec succès', 'success');
        } catch (\Exception $e) {
            $this->db->rollBack();
            return $this->redirect('index.php?action=historique-commandes', 'Impossible de supprimer la commande', 'danger');
        }
    }

    /**
     * === Fonctions utilitaires ===
     */

    /**
     * Calculer le total du panier
     */
    private function calculateCartTotal() {
        $total = 0;
        if (isset($_SESSION['panier'])) {
            foreach ($_SESSION['panier'] as $item) {
                $total += $item['prix'] * $item['quantite'];
            }
        }
        return $total;
    }

    /**
     * Calculer les totaux de la commande en fonction des options
     */
    private function calculateOrderTotals() {
        $subtotal = $this->calculateCartTotal();
        $is_express = $_SESSION['is_express'] ?? false;
        $mode_livraison = $_SESSION['mode_livraison'] ?? 'collecte';
        $methode_paiement = $_SESSION['methode_paiement'] ?? 'espece';

        $frais_service = $is_express ? round($subtotal * 0.5) : 0;
        $frais_livraison = $mode_livraison === 'livraison' ? 1000 : 0;
        
        $base_total = $subtotal + $frais_service + $frais_livraison;
        $frais_paiement = 0;
        
        if (in_array($methode_paiement, ['om', 'momo'])) {
            $frais_paiement = round($base_total * 0.02);
        }
        
        $grand_total = $base_total + $frais_paiement;

        return [
            'subtotal' => $subtotal,
            'frais_service' => $frais_service,
            'frais_livraison' => $frais_livraison,
            'frais_paiement' => $frais_paiement,
            'grand_total' => $grand_total
        ];
    }

    /**
     * Afficher le formulaire de livraison pour une commande prête
     */
    public function demandeLivraison() {
        $user = $_SESSION['user'];
        $id_commande = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id_commande) {
            return $this->redirect('index.php?action=historique-commandes', 'Commande non spécifiée', 'danger');
        }

        $commande = $this->commandeModel->getById($id_commande);

        if (!$commande || $commande['id_client'] != $user['id']) {
            return $this->redirect('index.php?action=historique-commandes', 'Commande introuvable', 'danger');
        }

        $statut = strtolower($commande['statut'] ?? '');
        if (!in_array($statut, ['prêt', 'prête', 'pret', 'prete'])) {
            return $this->redirect('index.php?action=historique-commandes', 'Cette commande n\'est pas prête pour la livraison', 'warning');
        }

        $data = [
            'user' => $user,
            'commande' => $commande,
            'title' => 'Demande de livraison'
        ];

        return $this->render('order/demande-livraison', $data);
    }

    /**
     * Traiter la soumission du formulaire de livraison
     */
    public function soumettreLivraison() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=historique-commandes');
        }

        $user = $_SESSION['user'];
        $id_commande = isset($_POST['id_commande']) ? (int)$_POST['id_commande'] : 0;
        $adresse = trim($_POST['adresse'] ?? '');
        $quartier = trim($_POST['quartier'] ?? '');
        $date_livraison = trim($_POST['date_livraison'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (!$id_commande || !$adresse || !$date_livraison || !$telephone) {
            return $this->redirect('index.php?action=demander-livraison&id=' . $id_commande, 'Veuillez remplir tous les champs obligatoires.', 'danger');
        }

        $commande = $this->commandeModel->getById($id_commande);

        if (!$commande || $commande['id_client'] != $user['id']) {
            return $this->redirect('index.php?action=historique-commandes', 'Commande introuvable', 'danger');
        }

        $statut = strtolower($commande['statut'] ?? '');
        if (!in_array($statut, ['prêt', 'prête', 'pret', 'prete'])) {
            return $this->redirect('index.php?action=historique-commandes', 'Cette commande n\'est pas prête pour la livraison', 'warning');
        }

        try {
            $this->db->beginTransaction();

            // 1. Enregistrer dans livraison_colection
            $lieu_detaille = "Adresse: " . $adresse;
            if ($quartier) {
                $lieu_detaille .= " (Quartier: " . $quartier . ")";
            }
            $lieu_detaille .= " | Tél: " . $telephone;
            if ($notes) {
                $lieu_detaille .= " | Notes: " . $notes;
            }

            // Vérifier s'il y a déjà une livraison pour cette commande
            $check_sql = "SELECT id FROM livraison_colection WHERE id_commande = :id_cmd";
            $stmt = $this->db->prepare($check_sql);
            $stmt->execute(['id_cmd' => $id_commande]);
            $existing = $stmt->fetch();

            if ($existing) {
                $sql = "UPDATE livraison_colection 
                        SET dateLivraison = :date_liv, lieu = :lieu 
                        WHERE id_commande = :id_cmd";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    'date_liv' => $date_livraison,
                    'lieu' => $lieu_detaille,
                    'id_cmd' => $id_commande
                ]);
            } else {
                $sql = "INSERT INTO livraison_colection (id_commande, id_client, dateLivraison, dateCollecte, lieu) 
                        VALUES (:id_cmd, :id_client, :date_liv, NULL, :lieu)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    'id_cmd' => $id_commande,
                    'id_client' => $user['id'],
                    'date_liv' => $date_livraison,
                    'lieu' => $lieu_detaille
                ]);
            }

            // 2. Mettre à jour le statut de la commande à "En livraison"
            $this->commandeModel->updateStatus($id_commande, 'En livraison');

            // 3. Envoyer des notifications
            // notification pour l'administrateur
            $admins_stmt = $this->db->query("SELECT id, email FROM Utilisateur WHERE Role = 'admin'");
            $admins = $admins_stmt->fetchAll();
            $message_admin = "Le client " . $user['nom'] . " " . $user['prenom'] . " a planifié la livraison de la commande #CMD-" . str_pad($id_commande, 4, '0', STR_PAD_LEFT) . " pour le " . date('d/m/Y', strtotime($date_livraison)) . ". Adresse: " . $adresse . " (Tél: " . $telephone . ").";
            
            foreach ($admins as $admin) {
                $stmt_notif = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (:id_user, 'Livraison', :msg, 0)");
                $stmt_notif->execute([
                    'id_user' => $admin['id'],
                    'msg' => $message_admin
                ]);

                if (!empty($admin['email'])) {
                    @mail($admin['email'], "Nouvelle demande de livraison - Commande #CMD-" . $id_commande, $message_admin);
                }
            }

            // notification pour l'employé
            if (!empty($commande['id_employer'])) {
                $emp_stmt = $this->db->prepare("SELECT email FROM Utilisateur WHERE id = :id");
                $emp_stmt->execute(['id' => $commande['id_employer']]);
                $emp_email = $emp_stmt->fetchColumn();

                $message_emp = "Une demande de livraison a été enregistrée pour la commande #CMD-" . str_pad($id_commande, 4, '0', STR_PAD_LEFT) . " pour le " . date('d/m/Y', strtotime($date_livraison)) . ".";
                
                $stmt_notif = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (:id_user, 'Livraison', :msg, 0)");
                $stmt_notif->execute([
                    'id_user' => $commande['id_employer'],
                    'msg' => $message_emp
                ]);

                if ($emp_email) {
                    @mail($emp_email, "Demande de livraison - Commande #CMD-" . $id_commande, $message_emp);
                }
            }

            // notification pour le client
            $message_client = "Votre demande de livraison pour la commande #CMD-" . str_pad($id_commande, 4, '0', STR_PAD_LEFT) . " a bien été enregistrée pour le " . date('d/m/Y', strtotime($date_livraison)) . ".";
            $stmt_notif = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (:id_user, 'Livraison', :msg, 0)");
            $stmt_notif->execute([
                'id_user' => $user['id'],
                'msg' => $message_client
            ]);

            if (!empty($user['email'])) {
                @mail($user['email'], "Confirmation de livraison - Commande #CMD-" . $id_commande, $message_client);
            }

            $this->db->commit();
            return $this->redirect('index.php?action=historique-commandes', 'Votre demande de livraison a été planifiée avec succès !', 'success');

        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Erreur soumission livraison: " . $e->getMessage());
            return $this->redirect('index.php?action=demander-livraison&id=' . $id_commande, 'Une erreur est survenue: ' . $e->getMessage(), 'danger');
        }
    }

    /**
     * Enregistrer l'avis d'un client
     */
    public function saveAvis() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=historique-commandes');
        }

        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            return $this->redirect('index.php?action=login');
        }

        $id_commande = (int)($_POST['id_commande'] ?? 0);
        $note = (int)($_POST['note'] ?? 0);
        $commentaire = trim($_POST['commentaire'] ?? '');

        if ($id_commande <= 0 || $note < 1 || $note > 5) {
            return $this->redirect('index.php?action=historique-commandes', 'Données invalides pour l\'évaluation.', 'danger');
        }

        try {
            $stmt = $this->db->prepare("INSERT INTO avis (id_commande, id_client, note, commentaire) VALUES (?, ?, ?, ?)");
            $stmt->execute([$id_commande, $user['id'], $note, $commentaire]);
            return $this->redirect('index.php?action=historique-commandes', 'Merci pour votre avis !', 'success');
        } catch (\Exception $e) {
            error_log("Erreur saveAvis: " . $e->getMessage());
            return $this->redirect('index.php?action=historique-commandes', 'Erreur lors de l\'enregistrement de votre avis.', 'danger');
        }
    }

    /**
     * Endpoint JSON pour afficher les détails d'une commande (Modal)
     */
    public function getDetailsJson() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            exit;
        }

        $commande = $this->commandeModel->getById($id);
        if (!$commande) {
            echo json_encode(['success' => false, 'message' => 'Commande introuvable']);
            exit;
        }

        $db = \App\Config\Database::getConnection();

        // Get articles
        $stmt = $db->prepare("
            SELECT cv.quantite, v.type as nom_vetement, s.nom as nom_service, s.prix_base as prix_unitaire
            FROM commande_contient_vetement cv
            JOIN Vetement v ON cv.id_vetement = v.id
            JOIN Service s ON cv.id_service = s.id
            WHERE cv.id_commande = ?
        ");
        $stmt->execute([$id]);
        $articles = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get reservation/livraison info
        $stmt2 = $db->prepare("SELECT * FROM reservation WHERE id_commande = ?");
        $stmt2->execute([$id]);
        $reservation = $stmt2->fetch(\PDO::FETCH_ASSOC);

        // Get paiement total
        $stmt3 = $db->prepare("SELECT SUM(montant) as deja_paye FROM paiement WHERE id_commande = ?");
        $stmt3->execute([$id]);
        $paiement_info = $stmt3->fetch(\PDO::FETCH_ASSOC);

        $subtotal = 0;
        foreach ($articles as $art) {
            $subtotal += ($art['prix_unitaire'] * $art['quantite']);
        }

        $data = [
            'success' => true,
            'commande' => [
                'id' => $commande['id'],
                'statut' => $commande['statut'],
                'dateDepot' => $commande['dateDepot'],
                'total' => $commande['Montantfinal']
            ],
            'reservation' => $reservation ? [
                'mode_livraison' => $reservation['mode_livraison'],
                'adresse_livraison' => $reservation['adresse_livraison'],
                'quartier_livraison' => $reservation['quartier_livraison'],
                'frais_livraison' => $reservation['frais_livraison'],
                'frais_service' => $reservation['frais_service'],
                'mode_paiement' => $reservation['mode_paiement'],
                'paiement_initial' => $reservation['paiement_initial'],
                'paiement_restant' => $reservation['paiement_restant'],
                'is_express' => $reservation['is_express']
            ] : null,
            'deja_paye' => $paiement_info['deja_paye'] ?? 0,
            'articles' => $articles,
            'subtotal' => $subtotal
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
