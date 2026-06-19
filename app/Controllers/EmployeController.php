<?php
namespace App\Controllers;

use App\Models\Service;
use App\Models\User;

/**
 * Contrôleur de l'espace employé.
 */
class EmployeController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->checkLogin(['employe']);
    }

    public function dashboard()
    {
        $user = $_SESSION['user'] ?? [];
        $employeeId = $user['id'] ?? null;

        $sqlAssigned = "SELECT COUNT(*) FROM commande_service WHERE id_employer = :id";
        $stmt = $this->db->prepare($sqlAssigned);
        $stmt->execute(['id' => $employeeId]);
        $total_taches = (int) $stmt->fetchColumn();

        $sqlComplete = "SELECT COUNT(*) FROM commande_service WHERE id_employer = :id AND statut = 'Prêt'";
        $stmt = $this->db->prepare($sqlComplete);
        $stmt->execute(['id' => $employeeId]);
        $taches_completees = (int) $stmt->fetchColumn();

        $sqlPending = "SELECT COUNT(*) FROM commande_service WHERE id_employer = :id AND statut IN ('Reçu', 'En attente')";
        $stmt = $this->db->prepare($sqlPending);
        $stmt->execute(['id' => $employeeId]);
        $taches_en_attente = (int) $stmt->fetchColumn();

        $sql = "SELECT cs.* FROM commande_service cs
                WHERE cs.id_employer = :id
                ORDER BY cs.dateDepot DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $employeeId]);
        $commandes = $stmt->fetchAll();

        foreach ($commandes as &$commande) {
            $commande['numero'] = '#CMD-' . str_pad($commande['id'], 4, '0', STR_PAD_LEFT);
            $commande['type'] = $commande['type'] ?? 'Service';
            $commande['pieces'] = $this->countPieces($commande['id']);
        }

        $this->render('dashboards/employe', [
            'user' => $user,
            'title' => 'Espace Employé',
            'total_taches' => $total_taches,
            'taches_completees' => $taches_completees,
            'taches_en_attente' => $taches_en_attente,
            'commandes' => $commandes,
        ]);
    }

    public function commandes()
    {
        $sql = "SELECT cs.*, u.nom, u.prenom,
                       COALESCE(GROUP_CONCAT(DISTINCT s.nom SEPARATOR ', '), 'Service') AS type_service
                FROM commande_service cs
                LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
                LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_contient_vetement ccv ON ccv.id_commande = cs.id
                LEFT JOIN service s ON s.id = ccv.id_service
                GROUP BY cs.id, cs.id_client, cs.id_employer, cs.id_reservation,
                         cs.dateDepot, cs.datePrevu, cs.dateRecuperation,
                         cs.statut, cs.montantTotal, cs.remise, cs.Montantfinal,
                         u.nom, u.prenom
                ORDER BY cs.dateDepot DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $commandes = $stmt->fetchAll();

        foreach ($commandes as &$commande) {
            $commande['numero'] = '#CMD-' . str_pad($commande['id'], 4, '0', STR_PAD_LEFT);
            $commande['type'] = $commande['type_service'] ?? 'Service';
            $commande['pieces'] = $this->countPieces($commande['id']);
            $commande['statut'] = $commande['statut'] ?? 'En attente';
            $commande['nom'] = $commande['nom'] ?? 'Client inconnu';
            $commande['prenom'] = $commande['prenom'] ?? '';
        }

        $this->render('employe/commandes', [
            'title' => 'Toutes les commandes',
            'commandes' => $commandes,
        ]);
    }

    public function clients()
    {
        $sql = "SELECT u.id, u.nom, u.prenom, u.email, c.adresse, c.quartier,
                       COUNT(cs.id) AS nb_commandes,
                       CASE WHEN u.Role = 'Actif' THEN 1 ELSE 0 END AS actif
                FROM Client c
                JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_service cs ON cs.id_client = c.id_utilisateur
                GROUP BY u.id, u.nom, u.prenom, u.email, c.adresse, c.quartier, u.Role
                ORDER BY nb_commandes DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $clients = $stmt->fetchAll();

        $this->render('employe/clients', [
            'title' => 'Clients',
            'clients' => $clients,
        ]);
    }

    public function performance()
    {
        $user = $_SESSION['user'] ?? [];
        $employeeId = $user['id'] ?? null;

        $sql = "SELECT statut, COUNT(*) AS total
                FROM commande_service
                WHERE id_employer = :id
                GROUP BY statut";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $employeeId]);
        $performance = $stmt->fetchAll();

        $this->render('employe/performance', [
            'title' => 'Performance',
            'performance' => $performance,
        ]);
    }

    public function profil()
    {
        $user = $_SESSION['user'] ?? [];
        $employeeId = $user['id'] ?? 0;

        $sql = "SELECT u.*, e.poste, e.dateEmbauche
                FROM Utilisateur u
                LEFT JOIN Employer e ON e.id_utilisateur = u.id
                WHERE u.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $employeeId]);
        $profil = $stmt->fetch();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM commande_service WHERE id_employer = :id");
        $stmt->execute(['id' => $employeeId]);
        $totalTasks = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM commande_service WHERE id_employer = :id AND statut = 'Prêt'");
        $stmt->execute(['id' => $employeeId]);
        $tasksReady = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM commande_service WHERE id_employer = :id AND statut IN ('En attente', 'Reçu')");
        $stmt->execute(['id' => $employeeId]);
        $tasksPending = (int) $stmt->fetchColumn();

        $message = $this->getFlash('message');

        $this->render('employe/profil', [
            'title' => 'Mon profil',
            'profil' => $profil ?: [],
            'totalTasks' => $totalTasks,
            'tasksReady' => $tasksReady,
            'tasksPending' => $tasksPending,
            'message' => $message,
        ]);
    }

    public function updateProfil()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=employe-profil');
        }

        $user = $_SESSION['user'] ?? [];
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        if (!$nom || !$prenom) {
            return $this->redirect('index.php?action=employe-profil', 'Le nom et le prénom sont requis.', 'danger');
        }

        try {
            $sql = "UPDATE Utilisateur SET nom = :nom, prenom = :prenom, telephone = :telephone WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'id' => $user['id'],
            ]);

            $_SESSION['user']['nom'] = $nom;
            $_SESSION['user']['prenom'] = $prenom;
            $_SESSION['user']['telephone'] = $telephone;

            return $this->redirect('index.php?action=employe-profil', 'Profil mis à jour avec succès.', 'success');
        } catch (\Exception $e) {
            return $this->redirect('index.php?action=employe-profil', 'Impossible de mettre à jour le profil. ' . $e->getMessage(), 'danger');
        }
    }

    public function updatePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=employe-profil');
        }

        $user = $_SESSION['user'] ?? [];
        $oldPassword = trim($_POST['old_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');

        if (!$oldPassword || !$newPassword || !$confirmPassword) {
            return $this->redirect('index.php?action=employe-profil', 'Tous les champs du mot de passe sont requis.', 'danger');
        }

        if ($newPassword !== $confirmPassword) {
            return $this->redirect('index.php?action=employe-profil', 'Les nouveaux mots de passe ne correspondent pas.', 'danger');
        }

        if (strlen($newPassword) < 8) {
            return $this->redirect('index.php?action=employe-profil', 'Le nouveau mot de passe doit contenir au moins 8 caractères.', 'danger');
        }

        $sql = "SELECT password FROM Utilisateur WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $user['id']]);
        $result = $stmt->fetch();
        $storedPassword = $result['password'] ?? '';

        if (!($oldPassword === $storedPassword || password_verify($oldPassword, $storedPassword))) {
            return $this->redirect('index.php?action=employe-profil', 'Mot de passe actuel incorrect.', 'danger');
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql = "UPDATE Utilisateur SET password = :password WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'password' => $hashedPassword,
            'id' => $user['id'],
        ]);

        return $this->redirect('index.php?action=employe-profil', 'Mot de passe modifié avec succès.', 'success');
    }

    public function updateStatus()
    {
        $user = $_SESSION['user'] ?? [];
        $id = (int) ($_POST['id'] ?? 0);
        $statut = trim($_POST['statut'] ?? '');

        if (!$id || !$statut) {
            return $this->redirect('index.php?action=employe-commandes', 'Données invalides', 'danger');
        }

        $stmt = $this->db->prepare('SELECT id FROM commande_service WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $commande = $stmt->fetch();

        if (!$commande) {
            return $this->redirect('index.php?action=employe-commandes', 'Commande introuvable', 'danger');
        }

        $this->db->prepare('UPDATE commande_service SET statut = :statut WHERE id = :id')->execute(['statut' => $statut, 'id' => $id]);
        
        // --- Notifications ---
        $stmtInfo = $this->db->prepare('SELECT cs.id_client, u.email, u.nom, u.prenom FROM commande_service cs JOIN Utilisateur u ON cs.id_client = u.id WHERE cs.id = :id');
        $stmtInfo->execute(['id' => $id]);
        $clientInfo = $stmtInfo->fetch();

        if ($clientInfo) {
            $message = '';
            $subject = '';
            if (strtolower($statut) === 'reçu' || strtolower($statut) === 'en cours') {
                $message = "Votre commande #CMD-" . str_pad($id, 4, '0', STR_PAD_LEFT) . " est maintenant en cours de traitement.";
                $subject = "Votre commande est en cours";
            } elseif (strtolower($statut) === 'prêt' || strtolower($statut) === 'pret') {
                $message = "Votre commande #CMD-" . str_pad($id, 4, '0', STR_PAD_LEFT) . " est prête !";
                $subject = "Votre commande est prête";
            }

            if (!empty($message)) {
                $stmtNotif = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (:id_user, 'Commande', :msg, 0)");
                $stmtNotif->execute([
                    'id_user' => $clientInfo['id_client'],
                    'msg' => $message
                ]);

                if (!empty($clientInfo['email'])) {
                    @mail($clientInfo['email'], $subject, $message . "\n\nMerci de faire confiance à notre pressing !");
                }
            }
        }
        // --- Fin Notifications ---

        return $this->redirect('index.php?action=employe-commandes', 'Statut mis à jour', 'success');
    }

    public function clientAjouter()
    {
        $this->render('employe/client-ajouter', [
            'title' => 'Ajouter un client',
        ]);
    }

    public function saveClient()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=employe-client-ajouter', 'Méthode non autorisée', 'danger');
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $quartier = trim($_POST['quartier'] ?? '');

        if (!$nom || !$prenom || !$email || !$password) {
            return $this->redirect('index.php?action=employe-client-ajouter', 'Nom, prénom, email et mot de passe sont requis.', 'danger');
        }

        $userModel = new User();
        $result = $userModel->registerClient($nom, $prenom, $email, $password, $adresse, $quartier);

        if (is_array($result) && isset($result['error'])) {
            return $this->redirect('index.php?action=employe-client-ajouter', $result['error'], 'danger');
        }

        return $this->redirect('index.php?action=employe-commandes', 'Client créé avec succès.', 'success');
    }

    public function commandeAjouter()
    {
        $services = (new Service())->getAll();

        $this->render('employe/commande-ajouter', [
            'title' => 'Nouvelle commande',
            'services' => $services,
        ]);
    }

    public function saveCommande()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=employe-commande-ajouter', 'Méthode non autorisée', 'danger');
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $instructions = trim($_POST['instructions'] ?? '');

        if (!$email || !$serviceId) {
            return $this->redirect('index.php?action=employe-commande-ajouter', 'Le client et le service sont requis.', 'danger');
        }

        $stmt = $this->db->prepare('SELECT id_utilisateur FROM Client WHERE id_utilisateur = (SELECT id FROM Utilisateur WHERE email = :email LIMIT 1)');
        $stmt->execute(['email' => $email]);
        $clientId = $stmt->fetchColumn();

        if (!$clientId) {
            return $this->redirect('index.php?action=employe-commande-ajouter', 'Aucun client trouvé pour cet email.', 'danger');
        }

        $service = (new Service())->getById($serviceId);
        $montant = (float) ($service['prix_base'] ?? 0);
        $employeeId = (int) ($_SESSION['user']['id'] ?? 0);

        $stmt = $this->db->prepare('INSERT INTO commande_service (id_client, id_employer, id_reservation, dateDepot, datePrevu, dateRecuperation, statut, montantTotal, remise, Montantfinal) VALUES (:client, :employer, NULL, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), NULL, :statut, :montant, 0, :montant)');
        $stmt->execute([
            'client' => $clientId,
            'employer' => $employeeId ?: null,
            'statut' => 'En attente',
            'montant' => $montant,
        ]);

        $commandeId = (int) $this->db->lastInsertId();
        $vetementId = (int) $this->db->query('SELECT id FROM vetement ORDER BY id LIMIT 1')->fetchColumn();

        if (!$vetementId) {
            return $this->redirect('index.php?action=employe-commande-ajouter', 'Aucun vêtement de référence n’est disponible.', 'danger');
        }

        $this->db->prepare('INSERT INTO commande_contient_vetement (id_commande, id_vetement, id_service, quantite, prix_unitaire) VALUES (:commande, :vetement, :service, 1, :prix)')->execute([
            'commande' => $commandeId,
            'vetement' => $vetementId,
            'service' => $serviceId,
            'prix' => $montant,
        ]);

        return $this->redirect('index.php?action=employe-commandes', 'Commande enregistrée avec succès.', 'success');
    }

    public function factures()
    {
        $sql = "SELECT f.*, cs.id AS commande_id, cs.Montantfinal, u.nom, u.prenom,
                       COALESCE(GROUP_CONCAT(DISTINCT s.nom SEPARATOR ', '), 'Pressing') AS services
                FROM Facture f
                JOIN commande_service cs ON cs.id = f.id_commande
                LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
                LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_contient_vetement ccv ON ccv.id_commande = cs.id
                LEFT JOIN service s ON s.id = ccv.id_service
                GROUP BY f.id, f.id_commande, f.dateFacture, f.montantTotal,
                         cs.id, cs.Montantfinal, u.nom, u.prenom
                ORDER BY f.dateFacture DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $factures = $stmt->fetchAll();

        $this->render('employe/factures', [
            'title'    => 'Factures',
            'factures' => $factures,
        ]);
    }

    public function genererFacture()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=employe-factures', 'Méthode non autorisée', 'danger');
        }

        $commandeId  = (int) ($_POST['commande_id'] ?? 0);
        $dateFacture = trim($_POST['date_facture'] ?? date('Y-m-d'));

        if (!$commandeId) {
            return $this->redirect('index.php?action=employe-factures', 'ID de commande invalide.', 'danger');
        }

        $stmt = $this->db->prepare(
            "SELECT id, Montantfinal, statut FROM commande_service WHERE id = :id"
        );
        $stmt->execute(['id' => $commandeId]);
        $commande = $stmt->fetch();

        if (!$commande) {
            return $this->redirect('index.php?action=employe-factures', 'Commande introuvable.', 'danger');
        }

        if (!in_array($commande['statut'], ['Prêt', 'Livré'], true)) {
            return $this->redirect(
                'index.php?action=employe-factures',
                'Seules les commandes "Prêt" ou "Livré" peuvent être facturées.',
                'warning'
            );
        }

        $stmt = $this->db->prepare("SELECT id FROM Facture WHERE id_commande = :id");
        $stmt->execute(['id' => $commandeId]);
        if ($stmt->fetch()) {
            return $this->redirect(
                'index.php?action=employe-factures',
                'Une facture existe déjà pour cette commande.',
                'warning'
            );
        }

        $stmt = $this->db->prepare(
            "INSERT INTO Facture (id_commande, dateFacture, montantTotal) VALUES (:cmd, :date, :montant)"
        );
        $stmt->execute([
            'cmd'     => $commandeId,
            'date'    => $dateFacture,
            'montant' => $commande['Montantfinal'],
        ]);

        return $this->redirect('index.php?action=employe-factures', 'Facture générée avec succès.', 'success');
    }

    public function livraisons()
    {
        $sql = "SELECT l.*, u.nom, u.prenom, cs.id AS commande_id, cs.statut AS statut,
                       r.adresse_livraison, r.quartier_livraison, r.adresse AS res_adresse, r.quartier AS res_quartier
                FROM Livraison_colection l
                LEFT JOIN Client c ON c.id_utilisateur = l.id_client
                LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_service cs ON cs.id = l.id_commande
                LEFT JOIN reservation r ON r.id_commande = l.id_commande
                ORDER BY l.dateCollecte DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $livraisons = $stmt->fetchAll();

        $this->render('employe/livraisons', [
            'title' => 'Livraisons',
            'livraisons' => $livraisons,
        ]);
    }

    private function countPieces($commandeId)
    {
        $sql = "SELECT COALESCE(SUM(quantite), 0) FROM commande_contient_vetement WHERE id_commande = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $commandeId]);
        return (int) $stmt->fetchColumn();
    }
    public function commandeDetails() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            return $this->redirect('index.php?action=employe-commandes', 'Commande invalide.', 'danger');
        }
        
        $commande = $this->db->query("SELECT cs.*, u.nom, u.prenom, u.email FROM commande_service cs LEFT JOIN Client c ON c.id_utilisateur = cs.id_client LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur WHERE cs.id = $id")->fetch();
        if (!$commande) {
            return $this->redirect('index.php?action=employe-commandes', 'Commande introuvable.', 'danger');
        }
        
        $sqlArt = "SELECT ccv.*, v.type as nom_vetement, s.nom as nom_service 
                   FROM commande_contient_vetement ccv
                   LEFT JOIN vetement v ON ccv.id_vetement = v.id
                   LEFT JOIN service s ON ccv.id_service = s.id
                   WHERE ccv.id_commande = $id";
        $articles = $this->db->query($sqlArt)->fetchAll();
        
        $reservation = $this->db->query("SELECT * FROM reservation WHERE id_commande = $id")->fetch();
        $deja_paye = $this->db->query("SELECT SUM(montant) FROM paiement WHERE id_commande = $id")->fetchColumn();
        
        $this->render('employe/commande-details', [
            'title' => 'Détails de la commande',
            'commande' => $commande,
            'articles' => $articles,
            'reservation' => $reservation ?: [],
            'deja_paye' => $deja_paye ?: 0
        ]);
    }

    public function getCommandeDetailsJson() {
        header('Content-Type: application/json');
        try {
            $id = (int)($_GET['id'] ?? 0);
            if (!$id) throw new \Exception('ID manquant');
            
            $commande = $this->db->query("SELECT * FROM commande_service WHERE id = $id")->fetch();
            if (!$commande) throw new \Exception('Commande introuvable');
            
            // Articles
            $sqlArt = "SELECT ccv.*, v.type as nom_vetement, s.nom as nom_service 
                       FROM commande_contient_vetement ccv
                       LEFT JOIN vetement v ON ccv.id_vetement = v.id
                       LEFT JOIN service s ON ccv.id_service = s.id
                       WHERE ccv.id_commande = $id";
            $articles = $this->db->query($sqlArt)->fetchAll();
            
            // Reservation
            $reservation = $this->db->query("SELECT * FROM reservation WHERE id_commande = $id")->fetch();
            
            $deja_paye = $this->db->query("SELECT SUM(montant) FROM paiement WHERE id_commande = $id")->fetchColumn();
            
            echo json_encode([
                'success' => true,
                'commande' => [
                    'statut' => $commande['statut'],
                    'total' => $commande['Montantfinal']
                ],
                'articles' => $articles,
                'reservation' => $reservation ?: null,
                'deja_paye' => $deja_paye
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
}
