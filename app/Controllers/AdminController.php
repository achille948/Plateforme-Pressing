<?php
namespace App\Controllers;

use App\Models\User;

/**
 * Contrôleur de l'espace administrateur.
 */
class AdminController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->checkLogin(['admin']);
    }

    public function dashboard()
    {
        $user = $_SESSION['user'] ?? [];

        $total_commandes = (int) $this->db->query("SELECT COUNT(*) FROM commande_service")->fetchColumn();
        $commandes_en_attente = (int) $this->db->query("SELECT COUNT(*) FROM commande_service WHERE statut IN ('Reçu', 'En attente')")->fetchColumn();
        $total_clients = (int) $this->db->query("SELECT COUNT(*) FROM Client")->fetchColumn();
        $revenus_total = (float) $this->db->query("SELECT COALESCE(SUM(Montantfinal), 0) FROM commande_service")->fetchColumn();

        // Vêtements en cours = commandes dont le statut n'est ni 'Prêt' ni 'Livré'
        $vetements_en_cours = (int) $this->db->query("SELECT COUNT(*) FROM commande_service WHERE statut NOT IN ('Prêt','Livré')")->fetchColumn();

        // Répartition des commandes par statut
        $statuts_raw = $this->db->query(
            "SELECT statut, COUNT(*) AS total FROM commande_service GROUP BY statut"
        )->fetchAll();
        $statuts = [];
        $total_cmd_for_pct = max(1, $total_commandes);
        foreach ($statuts_raw as $row) {
            $statuts[strtolower($row['statut'])] = (int)$row['total'];
        }
        $nb_en_attente   = $statuts['en attente']  ?? ($statuts['reçu'] ?? 0);
        $nb_en_lavage    = $statuts['en lavage']   ?? 0;
        $nb_en_repassage = $statuts['en repassage'] ?? 0;
        $nb_pret         = $statuts['prêt']        ?? ($statuts['pret'] ?? 0);

        // Commandes récentes avec nombre de vêtements
        $sql = "SELECT cs.id, cs.dateDepot, cs.statut, cs.Montantfinal, u.nom, u.prenom,
                       COALESCE(SUM(ccv.quantite), 0) AS nombre_vetements
                FROM commande_service cs
                LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
                LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_contient_vetement ccv ON ccv.id_commande = cs.id
                GROUP BY cs.id, cs.dateDepot, cs.statut, cs.Montantfinal, u.nom, u.prenom
                ORDER BY cs.dateDepot DESC
                LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $derniere_commandes = $stmt->fetchAll();

        // Employés actifs avec nb de commandes assignées
        $sqlEmp = "SELECT u.nom, u.prenom, e.poste,
                          COALESCE(COUNT(cs.id), 0) AS nb_commandes
                   FROM Employer e
                   JOIN Utilisateur u ON u.id = e.id_utilisateur
                   LEFT JOIN commande_service cs ON cs.id_employer = e.id_utilisateur
                   GROUP BY u.id, u.nom, u.prenom, e.poste
                   ORDER BY nb_commandes DESC
                   LIMIT 5";
        $employes_actifs = $this->db->query($sqlEmp)->fetchAll();

        // Activité récente : les 5 dernières commandes avec leur statut
        $sqlActivity = "SELECT cs.id, cs.statut, cs.dateDepot, u.nom, u.prenom
                        FROM commande_service cs
                        LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
                        LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                        ORDER BY cs.dateDepot DESC
                        LIMIT 5";
        $activites = $this->db->query($sqlActivity)->fetchAll();

        $this->render('dashboards/admin', [
            'user' => $user,
            'title' => 'Tableau de bord',
            'total_commandes' => $total_commandes,
            'commandes_en_attente' => $commandes_en_attente,
            'total_clients' => $total_clients,
            'revenus_total' => $revenus_total,
            'vetements_en_cours' => $vetements_en_cours,
            'derniere_commandes' => $derniere_commandes,
            'nb_en_attente' => $nb_en_attente,
            'nb_en_lavage' => $nb_en_lavage,
            'nb_en_repassage' => $nb_en_repassage,
            'nb_pret' => $nb_pret,
            'total_cmd_for_pct' => $total_cmd_for_pct,
            'employes_actifs' => $employes_actifs,
            'activites' => $activites,
        ]);
    }


    /**
     * Unified handler: updates both status AND assignment in one submit
     */
    public function updateCommande()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-commandes', 'Méthode non autorisée.', 'danger');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $statut = trim($_POST['statut'] ?? '');
        $id_employer = $_POST['id_employer'] ?? '';

        if (!$id || !$statut) {
            return $this->redirect('index.php?action=admin-commandes', 'Données invalides.', 'danger');
        }

        // 1) Update status
        $this->db->prepare('UPDATE commande_service SET statut = :statut WHERE id = :id')->execute(['statut' => $statut, 'id' => $id]);

        // 2) Update assignment
        if ($id_employer === '') {
            $this->db->prepare('UPDATE commande_service SET id_employer = NULL WHERE id = :id')->execute(['id' => $id]);
        } else {
            $empId = (int) $id_employer;
            $this->db->prepare('UPDATE commande_service SET id_employer = :emp WHERE id = :id')->execute(['emp' => $empId, 'id' => $id]);

            // Notify the employee
            $stmtNotif = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (?, 'Assignation', ?, 0)");
            $stmtNotif->execute([$empId, "Vous avez été assigné à la commande #CMD-" . str_pad($id, 4, '0', STR_PAD_LEFT) . "."]);
        }

        // 3) Notify client about status change
        $stmt = $this->db->prepare('SELECT cs.id_client, u.email, u.nom, u.prenom FROM commande_service cs JOIN Utilisateur u ON cs.id_client = u.id WHERE cs.id = :id');
        $stmt->execute(['id' => $id]);
        $clientInfo = $stmt->fetch();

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
                $stmtN = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (:id_user, 'Commande', :msg, 0)");
                $stmtN->execute(['id_user' => $clientInfo['id_client'], 'msg' => $message]);

                if (!empty($clientInfo['email'])) {
                    @mail($clientInfo['email'], $subject, $message . "\n\nMerci de faire confiance à notre pressing !");
                }
            }
        }

        return $this->redirect('index.php?action=admin-commandes', 'Commande mise à jour avec succès.', 'success');
    }

    public function updateStatus()
    {
        $id = (int) ($_POST['id'] ?? 0);
        $statut = trim($_POST['statut'] ?? '');

        if (!$id || !$statut) {
            return $this->redirect('index.php?action=admin-commandes', 'Données invalides', 'danger');
        }

        $this->db->prepare('UPDATE commande_service SET statut = :statut WHERE id = :id')->execute(['statut' => $statut, 'id' => $id]);
        
        // --- Notifications ---
        $stmt = $this->db->prepare('SELECT cs.id_client, u.email, u.nom, u.prenom FROM commande_service cs JOIN Utilisateur u ON cs.id_client = u.id WHERE cs.id = :id');
        $stmt->execute(['id' => $id]);
        $clientInfo = $stmt->fetch();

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
                // Insérer dans la base
                $stmtNotif = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (:id_user, 'Commande', :msg, 0)");
                $stmtNotif->execute([
                    'id_user' => $clientInfo['id_client'],
                    'msg' => $message
                ]);

                // Envoyer l'email
                if (!empty($clientInfo['email'])) {
                    @mail($clientInfo['email'], $subject, $message . "\n\nMerci de faire confiance à notre pressing !");
                }
            }
        }
        // --- Fin Notifications ---

        return $this->redirect('index.php?action=admin-commandes', 'Status de la commande mis à jour', 'success');
    }

    public function assignTask()
    {
        $id = (int) ($_POST['id'] ?? 0);
        $id_employer = $_POST['id_employer'] ?? '';

        if (!$id) {
            return $this->redirect('index.php?action=admin-commandes', 'Commande invalide', 'danger');
        }

        if ($id_employer === '') {
            $this->db->prepare('UPDATE commande_service SET id_employer = NULL WHERE id = :id')->execute(['id' => $id]);
            return $this->redirect('index.php?action=admin-commandes', 'Assignation retirée.', 'success');
        } else {
            $id_employer = (int) $id_employer;
            $this->db->prepare('UPDATE commande_service SET id_employer = :emp WHERE id = :id')->execute(['emp' => $id_employer, 'id' => $id]);
            
            // Notification
            $stmt = $this->db->prepare("INSERT INTO notification (id_utilisateur, type, message, lu) VALUES (?, 'Assignation', ?, 0)");
            $stmt->execute([$id_employer, "Vous avez été assigné à la commande #CMD-" . str_pad($id, 4, '0', STR_PAD_LEFT) . "."]);
            
            return $this->redirect('index.php?action=admin-commandes', 'Employé assigné avec succès.', 'success');
        }
    }

    public function commandes()
    {
        $sql = "SELECT cs.*, u.nom, u.prenom, c.adresse,
                       COALESCE(GROUP_CONCAT(DISTINCT s.nom SEPARATOR ', '), 'Service') AS type_service
                FROM commande_service cs
                LEFT JOIN Client c ON c.id_utilisateur = cs.id_client
                LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur
                LEFT JOIN commande_contient_vetement ccv ON ccv.id_commande = cs.id
                LEFT JOIN service s ON s.id = ccv.id_service
                GROUP BY cs.id, cs.id_client, cs.id_employer, cs.id_reservation,
                         cs.dateDepot, cs.datePrevu, cs.dateRecuperation,
                         cs.statut, cs.montantTotal, cs.remise, cs.Montantfinal,
                         u.nom, u.prenom, c.adresse
                ORDER BY cs.dateDepot DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $commandes = $stmt->fetchAll();

        foreach ($commandes as &$commande) {
            $commande['numero'] = '#CMD-' . str_pad($commande['id'], 4, '0', STR_PAD_LEFT);
            $commande['type'] = $commande['type_service'] ?? 'Service';
            $commande['pieces'] = $this->countPieces($commande['id']);
        }

        $employes = $this->db->query("SELECT u.id, u.nom, u.prenom FROM Employer e JOIN Utilisateur u ON u.id = e.id_utilisateur")->fetchAll();

        $this->render('admin/commandes', [
            'title' => 'Gestion des commandes',
            'commandes' => $commandes,
            'employes' => $employes,
        ]);
    }

    private function countPieces($commandeId)
    {
        $sql = "SELECT COALESCE(SUM(quantite), 0) FROM commande_contient_vetement WHERE id_commande = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $commandeId]);
        return (int) $stmt->fetchColumn();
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

        $this->render('admin/clients', [
            'title' => 'Clients',
            'clients' => $clients,
        ]);
    }

    public function performance()
    {
        // Query to get employee performance metrics
        $sql = "SELECT u.id, u.nom, u.prenom, e.poste,
                       (SELECT COUNT(*) FROM commande_service WHERE id_employer = u.id) AS assignees,
                       (SELECT COUNT(*) FROM commande_service WHERE id_employer = u.id AND statut IN ('Prêt', 'Prête', 'Pret', 'Prete', 'Livré', 'Livree', 'Livrée', 'Livre')) AS terminees
                FROM Employer e
                JOIN Utilisateur u ON u.id = e.id_utilisateur
                WHERE u.Role = 'Actif'";
        $employes_perf = $this->db->query($sql)->fetchAll();

        $this->render('admin/performance', [
            'title' => 'Performances Employés',
            'employes' => $employes_perf
        ]);
    }

    public function clientAjouter()
    {
        $this->render('admin/client-ajouter', [
            'title' => 'Ajouter un client',
        ]);
    }

    public function saveClient()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-clients', 'Méthode non autorisée', 'danger');
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $quartier = trim($_POST['quartier'] ?? '');

        if (!$nom || !$prenom || !$email || !$password) {
            return $this->redirect('index.php?action=admin-clients', 'Nom, prénom, email et mot de passe sont requis.', 'danger');
        }

        $result = (new User())->registerClient($nom, $prenom, $email, $password, $adresse, $quartier);

        if (is_array($result) && isset($result['error'])) {
            return $this->redirect('index.php?action=admin-clients', $result['error'], 'danger');
        }

        return $this->redirect('index.php?action=admin-clients', 'Client ajouté avec succès.', 'success');
    }

    public function employeAjouter()
    {
        $this->render('admin/employe-ajouter', [
            'title' => 'Ajouter un employé',
        ]);
    }

    public function saveEmploye()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-employes', 'Méthode non autorisée', 'danger');
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password'] ?? '');
        $poste = trim($_POST['poste'] ?? 'Employé');

        if (!$nom || !$prenom || !$email || !$password) {
            return $this->redirect('index.php?action=admin-employes', 'Nom, prénom, email et mot de passe sont requis.', 'danger');
        }

        $result = (new User())->registerEmploye($nom, $prenom, $email, $password, $poste);

        if (!$result) {
            return $this->redirect('index.php?action=admin-employes', 'Impossible d’ajouter cet employé.', 'danger');
        }

        return $this->redirect('index.php?action=admin-employes', 'Employé ajouté avec succès.', 'success');
    }

    public function employes()
    {
        $sql = "SELECT u.id, u.nom, u.prenom, u.email, e.poste, e.dateEmbauche
                FROM Employer e
                JOIN Utilisateur u ON u.id = e.id_utilisateur
                ORDER BY e.dateEmbauche DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $employes = $stmt->fetchAll();

        $this->render('admin/employes', [
            'title' => 'Employés',
            'employes' => $employes,
        ]);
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

        $this->render('admin/factures', [
            'title' => 'Factures',
            'factures' => $factures,
        ]);
    }

    public function genererFacture()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-factures', 'Méthode non autorisée', 'danger');
        }

        $commandeId = (int) ($_POST['commande_id'] ?? 0);
        $dateFacture = trim($_POST['date_facture'] ?? date('Y-m-d'));

        if (!$commandeId) {
            return $this->redirect('index.php?action=admin-factures', 'ID de commande invalide.', 'danger');
        }

        // Vérifier que la commande existe et est éligible
        $stmt = $this->db->prepare(
            "SELECT id, Montantfinal, statut FROM commande_service WHERE id = :id"
        );
        $stmt->execute(['id' => $commandeId]);
        $commande = $stmt->fetch();

        if (!$commande) {
            return $this->redirect('index.php?action=admin-factures', 'Commande introuvable.', 'danger');
        }

        // Vérifier si une facture existe déjà
        $stmt = $this->db->prepare("SELECT id FROM Facture WHERE id_commande = :id");
        $stmt->execute(['id' => $commandeId]);
        if ($stmt->fetch()) {
            return $this->redirect('index.php?action=admin-factures', 'Une facture existe déjà pour cette commande.', 'warning');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO Facture (id_commande, dateFacture, montantTotal) VALUES (:cmd, :date, :montant)"
        );
        $stmt->execute([
            'cmd'     => $commandeId,
            'date'    => $dateFacture,
            'montant' => $commande['Montantfinal'],
        ]);

        return $this->redirect('index.php?action=admin-factures', 'Facture générée avec succès.', 'success');
    }

    public function rapports()
    {
        $sqlTotal = "SELECT COUNT(*) AS total, SUM(Montantfinal) AS revenu FROM commande_service";
        $rapportTotal = $this->db->query($sqlTotal)->fetch();

        $sqlMonthly = "SELECT MONTH(dateDepot) AS mois, COUNT(*) AS total, SUM(Montantfinal) AS montant
                       FROM commande_service
                       GROUP BY MONTH(dateDepot)
                       ORDER BY mois DESC
                       LIMIT 6";
        $stmt = $this->db->prepare($sqlMonthly);
        $stmt->execute();
        $rapports = $stmt->fetchAll();

        $this->render('admin/rapports', [
            'title' => 'Rapports',
            'rapports' => $rapports,
            'total_commandes' => $rapportTotal['total'] ?? 0,
            'revenu_total' => $rapportTotal['revenu'] ?? 0,
        ]);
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

        $this->render('admin/livraisons', [
            'title' => 'Livraisons',
            'livraisons' => $livraisons,
        ]);
    }

    public function tarifs()
    {
        $sql = "SELECT * FROM Service ORDER BY nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $tarifs = $stmt->fetchAll();

        $this->render('admin/tarifs', [
            'title' => 'Tarifs & services',
            'tarifs' => $tarifs,
        ]);
    }

    public function parametres()
    {
        $sql = "SELECT * FROM parametre_sys ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $parametres = $stmt->fetchAll();

        $this->render('admin/parametres', [
            'title' => 'Paramètres',
            'parametres' => $parametres,
            'message' => $this->getFlash('message'),
        ]);
    }

    /**
     * Sauvegarder les paramètres système envoyés depuis le formulaire admin
     */
    public function saveParametres()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-parametres');
        }

        $allowed = [
            'app_name',
            'site_email',
            'theme_color',
            'accent_color'
        ];

        try {
            foreach ($allowed as $key) {
                if (!array_key_exists($key, $_POST)) {
                    continue;
                }

                $value = trim($_POST[$key] ?? '');
                $this->saveSetting($key, $value);
            }

            $logoPath = $this->handleLogoUpload();
            if ($logoPath) {
                $this->saveSetting('logo_path', $logoPath);
            }

            return $this->redirect('index.php?action=admin-parametres', 'Paramètres mis à jour.', 'success');
        } catch (\Exception $e) {
            return $this->redirect('index.php?action=admin-parametres', 'Erreur lors de la sauvegarde: ' . $e->getMessage(), 'danger');
        }
    }

    private function saveSetting($cle, $value)
    {
        $stmt = $this->db->prepare('SELECT id FROM parametre_sys WHERE cle = :cle LIMIT 1');
        $stmt->execute(['cle' => $cle]);
        $exists = $stmt->fetch();

        if ($exists) {
            $upd = $this->db->prepare('UPDATE parametre_sys SET couleur = :val, dateMaj = CURDATE() WHERE cle = :cle');
            $upd->execute(['val' => $value, 'cle' => $cle]);
        } else {
            $ins = $this->db->prepare('INSERT INTO parametre_sys (cle, dateMaj, couleur) VALUES (:cle, CURDATE(), :val)');
            $ins->execute(['cle' => $cle, 'val' => $value]);
        }
    }

    private function handleLogoUpload()
    {
        if (!isset($_FILES['logo']) || $_FILES['logo']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['logo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Erreur lors du téléchargement du logo.');
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            throw new \Exception('Le logo ne doit pas dépasser 5 Mo.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/png', 'image/jpeg', 'image/webp', 'image/svg', 'image/svg+xml', 'text/plain', 'application/octet-stream'];
        if (!in_array($mime, $allowed, true)) {
            throw new \Exception('Format de logo non autorisé.');
        }

        $uploadDir = dirname(dirname(__DIR__)) . '/public/uploads/system';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . strtolower($ext);
        $target = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new \Exception('Impossible d\'enregistrer le logo.');
        }

        return 'uploads/system/' . $filename;
    }

    public function vetements()
    {
        $sql = "SELECT * FROM vetement ORDER BY type ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $vetements = $stmt->fetchAll();

        $this->render('admin/vetements', [
            'title' => 'Vêtements',
            'vetements' => $vetements,
        ]);
    }

    public function vetementAjouter()
    {
        $this->render('admin/vetement-ajouter', [
            'title' => 'Ajouter un vêtement',
        ]);
    }

    public function modifierVetement()
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT * FROM vetement WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $vetement = $stmt->fetch();

        if (!$vetement) {
            return $this->redirect('index.php?action=admin-vetements', 'Vêtement introuvable.', 'warning');
        }

        $this->render('admin/vetement-modifier', [
            'title' => 'Modifier un vêtement',
            'vetement' => $vetement,
        ]);
    }

    public function saveVetement()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-vetements', 'Méthode non autorisée.', 'danger');
        }

        $id = (int)($_POST['id'] ?? 0);
        $type = trim($_POST['type'] ?? '');
        $categorie = trim($_POST['categorie'] ?? '');
        $couleur = trim($_POST['couleur'] ?? '');
        $taille = trim($_POST['taille'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!$type) {
            return $this->redirect('index.php?action=admin-vetements', 'Le type de vêtement est requis.', 'danger');
        }

        if ($id > 0) {
            $stmt = $this->db->prepare("UPDATE vetement SET type = :type, categorie = :categorie, couleur = :couleur, taille = :taille, description = :description WHERE id = :id");
            $stmt->execute([
                'type' => $type,
                'categorie' => $categorie,
                'couleur' => $couleur,
                'taille' => $taille,
                'description' => $description,
                'id' => $id
            ]);
            $msg = 'Vêtement modifié avec succès.';
        } else {
            $stmt = $this->db->prepare("INSERT INTO vetement (type, categorie, couleur, taille, description) VALUES (:type, :categorie, :couleur, :taille, :description)");
            $stmt->execute([
                'type' => $type,
                'categorie' => $categorie,
                'couleur' => $couleur,
                'taille' => $taille,
                'description' => $description
            ]);
            $msg = 'Vêtement ajouté avec succès.';
        }

        return $this->redirect('index.php?action=admin-vetements', $msg, 'success');
    }

    public function tarifAjouter()
    {
        $this->render('admin/tarif-ajouter', [
            'title' => 'Nouveau tarif',
        ]);
    }

    public function modifierTarif()
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT * FROM Service WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $tarif = $stmt->fetch();

        if (!$tarif) {
            return $this->redirect('index.php?action=admin-tarifs', 'Service/tarif introuvable.', 'warning');
        }

        $this->render('admin/tarif-modifier', [
            'title' => 'Modifier tarif',
            'tarif' => $tarif,
        ]);
    }

    public function saveTarif()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-tarifs', 'Méthode non autorisée.', 'danger');
        }

        $id = (int)($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categorie = trim($_POST['categorie'] ?? '');
        $type = trim($_POST['type'] ?? 'service');
        $prix_base = (float)($_POST['prix_base'] ?? 0);

        if (!$nom || $prix_base <= 0) {
            return $this->redirect('index.php?action=admin-tarifs', 'Le nom et un prix valide sont requis.', 'danger');
        }

        if ($id > 0) {
            $stmt = $this->db->prepare("UPDATE Service SET nom = :nom, description = :description, categorie = :categorie, type = :type, prix_base = :prix_base WHERE id = :id");
            $stmt->execute([
                'nom' => $nom,
                'description' => $description,
                'categorie' => $categorie,
                'type' => $type,
                'prix_base' => $prix_base,
                'id' => $id
            ]);
            $msg = 'Service/tarif modifié avec succès.';
        } else {
            $stmt = $this->db->prepare("INSERT INTO Service (nom, description, categorie, type, prix_base) VALUES (:nom, :description, :categorie, :type, :prix_base)");
            $stmt->execute([
                'nom' => $nom,
                'description' => $description,
                'categorie' => $categorie,
                'type' => $type,
                'prix_base' => $prix_base
            ]);
            $msg = 'Service/tarif ajouté avec succès.';
        }

        return $this->redirect('index.php?action=admin-tarifs', $msg, 'success');
    }

    public function livraisonAjouter()
    {
        $clients = $this->db->query("SELECT u.id, u.nom, u.prenom FROM Client c JOIN Utilisateur u ON u.id = c.id_utilisateur ORDER BY u.nom ASC")->fetchAll();
        $commandes = $this->db->query("SELECT id FROM commande_service ORDER BY id DESC")->fetchAll();

        $this->render('admin/livraison-ajouter', [
            'title' => 'Planifier une livraison',
            'clients' => $clients,
            'commandes' => $commandes,
        ]);
    }

    public function saveLivraison()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-livraisons', 'Méthode non autorisée.', 'danger');
        }

        $id_commande = isset($_POST['id_commande']) && $_POST['id_commande'] !== '' ? (int)$_POST['id_commande'] : null;
        $id_client = (int)($_POST['id_client'] ?? 0);
        $dateLivraison = trim($_POST['dateLivraison'] ?? '');
        $dateCollecte = trim($_POST['dateCollecte'] ?? '');
        $lieu_livraison = trim($_POST['lieu_livraison'] ?? '');
        $lieu_collection = trim($_POST['lieu_collection'] ?? '');

        if (!$id_client) {
            return $this->redirect('index.php?action=admin-livraisons', 'Le client est requis.', 'danger');
        }

        if ($id_commande) {
            // Vérifier s'il y a déjà une livraison pour cette commande
            $stmt = $this->db->prepare("SELECT id FROM livraison_colection WHERE id_commande = :id_commande");
            $stmt->execute(['id_commande' => $id_commande]);
            if ($stmt->fetch()) {
                return $this->redirect('index.php?action=admin-livraisons', 'Cette commande a déjà une livraison planifiée.', 'danger');
            }
        }

        $stmt = $this->db->prepare("INSERT INTO livraison_colection (id_commande, id_client, dateLivraison, dateCollecte, lieu_livraison, lieu_collection) VALUES (:id_commande, :id_client, :dateLivraison, :dateCollecte, :lieu_livraison, :lieu_collection)");
        $stmt->execute([
            'id_commande' => $id_commande,
            'id_client' => $id_client,
            'dateLivraison' => !empty($dateLivraison) ? $dateLivraison : null,
            'dateCollecte' => !empty($dateCollecte) ? $dateCollecte : null,
            'lieu_livraison' => $lieu_livraison,
            'lieu_collection' => $lieu_collection
        ]);

        return $this->redirect('index.php?action=admin-livraisons', 'Livraison/collecte planifiée avec succès.', 'success');
    }

    public function modifierEmploye()
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT u.id, u.nom, u.prenom, u.email, e.poste FROM Employer e JOIN Utilisateur u ON u.id = e.id_utilisateur WHERE u.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $employe = $stmt->fetch();

        if (!$employe) {
            return $this->redirect('index.php?action=admin-employes', 'Employé introuvable.', 'warning');
        }

        $this->render('admin/employe-modifier', [
            'title' => 'Modifier employé',
            'employe' => $employe,
        ]);
    }

    public function updateEmploye()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-employes', 'Méthode non autorisée.', 'danger');
        }

        $id = (int)($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $poste = trim($_POST['poste'] ?? 'Employé');
        $password = trim($_POST['password'] ?? '');

        if (!$id || !$nom || !$prenom || !$email) {
            return $this->redirect('index.php?action=admin-employes', 'Tous les champs sont requis.', 'danger');
        }

        if ($password !== '') {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE Utilisateur SET nom = :nom, prenom = :prenom, email = :email, password = :password WHERE id = :id");
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $hashed,
                'id' => $id
            ]);
        } else {
            $stmt = $this->db->prepare("UPDATE Utilisateur SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id");
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'id' => $id
            ]);
        }

        $stmt = $this->db->prepare("UPDATE Employer SET poste = :poste WHERE id_utilisateur = :id");
        $stmt->execute(['poste' => $poste, 'id' => $id]);

        return $this->redirect('index.php?action=admin-employes', 'Employé mis à jour avec succès.', 'success');
    }

    public function modifierClient()
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT u.id, u.nom, u.prenom, u.email, c.adresse, c.quartier, u.Role AS role FROM Client c JOIN Utilisateur u ON u.id = c.id_utilisateur WHERE u.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $client = $stmt->fetch();

        if (!$client) {
            return $this->redirect('index.php?action=admin-clients', 'Client introuvable.', 'warning');
        }

        $this->render('admin/client-modifier', [
            'title' => 'Modifier client',
            'client' => $client,
        ]);
    }

    public function updateClient()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-clients', 'Méthode non autorisée.', 'danger');
        }

        $id = (int)($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $adresse = trim($_POST['adresse'] ?? '');
        $quartier = trim($_POST['quartier'] ?? '');
        $role = trim($_POST['role'] ?? 'Actif');

        if (!$id || !$nom || !$prenom || !$email) {
            return $this->redirect('index.php?action=admin-clients', 'Tous les champs sont requis.', 'danger');
        }

        $stmt = $this->db->prepare("UPDATE Utilisateur SET nom = :nom, prenom = :prenom, email = :email, Role = :role WHERE id = :id");
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'role' => $role,
            'id' => $id
        ]);

        $stmt = $this->db->prepare("UPDATE Client SET adresse = :adresse, quartier = :quartier WHERE id_utilisateur = :id");
        $stmt->execute([
            'adresse' => $adresse,
            'quartier' => $quartier,
            'id' => $id
        ]);

        return $this->redirect('index.php?action=admin-clients', 'Client mis à jour avec succès.', 'success');
    }

    public function deleteVetement()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-vetements', 'Méthode non autorisée.', 'danger');
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->prepare("DELETE FROM vetement WHERE id = ?")->execute([$id]);
        }
        return $this->redirect('index.php?action=admin-vetements', 'Vêtement supprimé avec succès.', 'success');
    }

    public function deleteTarif()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-tarifs', 'Méthode non autorisée.', 'danger');
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->prepare("DELETE FROM Service WHERE id = ?")->execute([$id]);
        }
        return $this->redirect('index.php?action=admin-tarifs', 'Service supprimé avec succès.', 'success');
    }

    public function deleteEmploye()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-employes', 'Méthode non autorisée.', 'danger');
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->prepare("DELETE FROM Employer WHERE id_utilisateur = ?")->execute([$id]);
            $this->db->prepare("DELETE FROM Utilisateur WHERE id = ?")->execute([$id]);
        }
        return $this->redirect('index.php?action=admin-employes', 'Employé supprimé avec succès.', 'success');
    }

    public function deleteClient()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-clients', 'Méthode non autorisée.', 'danger');
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->prepare("DELETE FROM Client WHERE id_utilisateur = ?")->execute([$id]);
            $this->db->prepare("DELETE FROM Utilisateur WHERE id = ?")->execute([$id]);
        }
        return $this->redirect('index.php?action=admin-clients', 'Client supprimé avec succès.', 'success');
    }

    public function deleteLivraison()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('index.php?action=admin-livraisons', 'Méthode non autorisée.', 'danger');
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->prepare("DELETE FROM Livraison_colection WHERE id = ?")->execute([$id]);
        }
        return $this->redirect('index.php?action=admin-livraisons', 'Livraison supprimée avec succès.', 'success');
    }
    public function commandeDetails() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            return $this->redirect('index.php?action=admin-commandes', 'Commande invalide.', 'danger');
        }
        
        $commande = $this->db->query("SELECT cs.*, u.nom, u.prenom, u.email FROM commande_service cs LEFT JOIN Client c ON c.id_utilisateur = cs.id_client LEFT JOIN Utilisateur u ON u.id = c.id_utilisateur WHERE cs.id = $id")->fetch();
        if (!$commande) {
            return $this->redirect('index.php?action=admin-commandes', 'Commande introuvable.', 'danger');
        }
        
        $sqlArt = "SELECT ccv.*, v.type as nom_vetement, s.nom as nom_service 
                   FROM commande_contient_vetement ccv
                   LEFT JOIN vetement v ON ccv.id_vetement = v.id
                   LEFT JOIN service s ON ccv.id_service = s.id
                   WHERE ccv.id_commande = $id";
        $articles = $this->db->query($sqlArt)->fetchAll();
        
        $reservation = $this->db->query("SELECT * FROM reservation WHERE id_commande = $id")->fetch();
        $deja_paye = $this->db->query("SELECT SUM(montant) FROM paiement WHERE id_commande = $id")->fetchColumn();
        
        $this->render('admin/commande-details', [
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

