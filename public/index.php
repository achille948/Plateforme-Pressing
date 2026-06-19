<?php
/**
 * PressNet - Point d'entrée principal (index.php)
 * Architecture MVC
 */

// Paramètres de session
$SESSION_LIFETIME = 300; // 5 minutes d'inactivité

if (session_status() == PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', (string) $SESSION_LIFETIME);
    session_set_cookie_params([
        'lifetime' => $SESSION_LIFETIME,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

if (!empty($_SESSION['user'])) {
    $lastActivity = $_SESSION['last_activity'] ?? time();

    if ((time() - $lastActivity) > $SESSION_LIFETIME) {
        session_unset();
        session_destroy();
        $_SESSION = [];
        header('Location: index.php?action=login&expired=1');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

// Définir le chemin racine
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('ROOT_URL', 'http://localhost/projet/public');

// Autoloader simple et robuste
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = APP_PATH . '/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    } else {
        error_log("Classe non trouvée: $class (chemin: $file)");
    }
});

// Charger les helpers
require_once APP_PATH . '/helpers.php';

// Charger la configuration
require_once APP_PATH . '/Config/Config.php';

// Routeur
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\EmployeController;
use App\Controllers\OrderController;
use App\Controllers\ProfileController;
use App\Controllers\SearchController;

$action = $_GET['action'] ?? 'login';

try {
    switch ($action) {
        // ===== AUTHENTIFICATION =====
        case 'login':
            (new AuthController())->showLogin();
            break;
        // Alias français
        case 'connexion':
            (new AuthController())->showLogin();
            break;
        case 'submit-login':
            (new AuthController())->login();
            break;
        case 'soumettre-connexion':
            (new AuthController())->login();
            break;
        case 'register':
            (new AuthController())->showRegister();
            break;
        case 'inscription':
            (new AuthController())->showRegister();
            break;
        case 'submit-register':
            (new AuthController())->register();
            break;
        case 'soumettre-inscription':
            (new AuthController())->register();
            break;
        case 'logout':
            (new AuthController())->logout();
            break;
        case 'deconnexion':
            (new AuthController())->logout();
            break;
        case 'add-admin':
            (new AuthController())->registerAdmin();
            break;
        case 'add-employe':
            (new AuthController())->registerEmploye();
            break;

        // ===== TABLEAUX DE BORD =====
        case 'dashboard-admin':
            (new DashboardController())->admin();
            break;
        case 'tableau-admin':
            (new DashboardController())->admin();
            break;
        case 'dashboard-employe':
            (new DashboardController())->employe();
            break;
        case 'tableau-employe':
            (new DashboardController())->employe();
            break;
        case 'dashboard-client':
            (new DashboardController())->client();
            break;
        case 'tableau-client':
            (new DashboardController())->client();
            break;
        case 'mark-notifications-read':
            (new DashboardController())->markNotificationsRead();
            break;

        // ===== PAGES ADMIN ET EMPLOYÉ =====
        case 'admin-dashboard':
        case 'admin-home':
            (new AdminController())->dashboard();
            break;
        case 'admin-commandes':
            (new AdminController())->commandes();
            break;
        case 'admin-assign-task':
            (new AdminController())->assignTask();
            break;
        case 'admin-clients':
            (new AdminController())->clients();
            break;
        case 'admin-client-ajouter':
            (new AdminController())->clientAjouter();
            break;
        case 'admin-save-client':
            (new AdminController())->saveClient();
            break;
        case 'admin-employes':
            (new AdminController())->employes();
            break;
        case 'admin-performance':
            (new AdminController())->performance();
            break;
        case 'admin-employe-ajouter':
            (new AdminController())->employeAjouter();
            break;
        case 'admin-save-employe':
            (new AdminController())->saveEmploye();
            break;
        case 'admin-factures':
            (new AdminController())->factures();
            break;
        case 'admin-generer-facture':
            (new AdminController())->genererFacture();
            break;
        case 'admin-rapports':
            (new AdminController())->rapports();
            break;
        case 'admin-livraisons':
            (new AdminController())->livraisons();
            break;
        case 'admin-tarifs':
            (new AdminController())->tarifs();
            break;
        case 'admin-parametres':
            (new AdminController())->parametres();
            break;
        case 'admin-save-parametres':
            (new AdminController())->saveParametres();
            break;
        case 'admin-vetements':
            (new AdminController())->vetements();
            break;
        case 'admin-vetement-ajouter':
            (new AdminController())->vetementAjouter();
            break;
        case 'admin-save-vetement':
            (new AdminController())->saveVetement();
            break;
        case 'admin-tarif-ajouter':
            (new AdminController())->tarifAjouter();
            break;
        case 'admin-save-tarif':
            (new AdminController())->saveTarif();
            break;
        case 'admin-livraison-ajouter':
            (new AdminController())->livraisonAjouter();
            break;
        case 'admin-save-livraison':
            (new AdminController())->saveLivraison();
            break;
        case 'admin-modifier-employe':
            (new AdminController())->modifierEmploye();
            break;
        case 'admin-update-employe':
            (new AdminController())->updateEmploye();
            break;
        case 'admin-modifier-vetement':
            (new AdminController())->modifierVetement();
            break;
        case 'admin-modifier-tarif':
            (new AdminController())->modifierTarif();
            break;
        case 'admin-modifier-client':
            (new AdminController())->modifierClient();
            break;
        case 'admin-update-client':
            (new AdminController())->updateClient();
            break;
        case 'admin-delete-vetement':
            (new AdminController())->deleteVetement();
            break;
        case 'admin-delete-tarif':
            (new AdminController())->deleteTarif();
            break;
        case 'admin-delete-employe':
            (new AdminController())->deleteEmploye();
            break;
        case 'admin-delete-client':
            (new AdminController())->deleteClient();
            break;
        case 'admin-delete-livraison':
            (new AdminController())->deleteLivraison();
            break;


        case 'employe-dashboard':
            (new EmployeController())->dashboard();
            break;
        case 'employe-commandes':
            (new EmployeController())->commandes();
            break;
        case 'employe-clients':
            (new EmployeController())->clients();
            break;
        case 'employe-performance':
            (new EmployeController())->performance();
            break;
        case 'employe-profil':
            (new EmployeController())->profil();
            break;
        case 'employe-update-profil':
            (new EmployeController())->updateProfil();
            break;
        case 'employe-update-password':
            (new EmployeController())->updatePassword();
            break;
        case 'employe-client-ajouter':
            (new EmployeController())->clientAjouter();
            break;
        case 'employe-save-client':
            (new EmployeController())->saveClient();
            break;
        case 'employe-commande-ajouter':
            (new EmployeController())->commandeAjouter();
            break;
        case 'employe-save-commande':
            (new EmployeController())->saveCommande();
            break;
        case 'employe-factures':
            (new EmployeController())->factures();
            break;
        case 'employe-generer-facture':
            (new EmployeController())->genererFacture();
            break;
        case 'employe-livraisons':
            (new EmployeController())->livraisons();
            break;

        // ===== COMMANDES - PROCESSUS COMPLET =====
        case 'nouvelle-commande':
            (new OrderController())->selectArticles();
            break;
        case 'commande-ajouter-panier':
            (new OrderController())->addToCart();
            break;
        case 'commande-supprimer-panier':
            (new OrderController())->removeFromCart();
            break;
        case 'resume-commande':
            (new OrderController())->summary();
            break;
        case 'choix-livraison':
            (new OrderController())->delivery();
            break;
        case 'commande-mettre-a-jour-livraison':
            (new OrderController())->updateDelivery();
            break;
        case 'paiement-commande':
            (new OrderController())->payment();
            break;
        case 'commande-mettre-a-jour-paiement':
            (new OrderController())->updatePayment();
            break;
        case 'commande-confirmer':
            (new OrderController())->confirm();
            break;
        case 'confirmation-commande':
            (new OrderController())->confirmation();
            break;
        case 'order-track':
        case 'suivi-commande':
            (new OrderController())->track();
            break;
        case 'historique-commandes':
            (new OrderController())->history();
            break;
        case 'annuler-commande':
            (new OrderController())->cancel();
            break;
        case 'demander-livraison':
            (new OrderController())->demandeLivraison();
            break;
        case 'soumettre-livraison':
            (new OrderController())->soumettreLivraison();
            break;
        case 'client-save-avis':
            (new OrderController())->saveAvis();
            break;
        case 'commande-details-json':
            (new OrderController())->getDetailsJson();
            break;

        case 'employe-update-status':
            (new EmployeController())->updateStatus();
            break;
        case 'admin-update-commande':
            (new AdminController())->updateCommande();
            break;
        case 'admin-update-status':
            (new AdminController())->updateStatus();
            break;
        case 'admin-commande-details-json':
            (new AdminController())->getCommandeDetailsJson();
            break;
        case 'admin-commande-details':
            (new AdminController())->commandeDetails();
            break;
        case 'employe-commande-details-json':
            (new EmployeController())->getCommandeDetailsJson();
            break;
        case 'employe-commande-details':
            (new EmployeController())->commandeDetails();
            break;

        // ===== PROFIL CLIENT =====
        case 'profile':
            (new ProfileController())->index();
            break;
        case 'profile-update':
            (new ProfileController())->updateProfile();
            break;
        case 'profile-password':
            (new ProfileController())->updatePassword();
            break;
        case 'profile-address':
            (new ProfileController())->addAddress();
            break;
        case 'profile-upload-photo':
            (new ProfileController())->uploadProfilePhoto();
            break;

        // ===== RECHERCHE ADMIN =====
        case 'admin-search':
            (new SearchController())->search();
            break;

        default:
            header("Location: index.php?action=login");
            exit();
    }
} catch (Exception $e) {
    error_log("Erreur: " . $e->getMessage());
    die("Erreur: " . $e->getMessage());
}
