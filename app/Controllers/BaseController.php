<?php
namespace App\Controllers;

use App\Config\Config;
use App\Config\Database;

/**
 * Contrôleur de base - Tous les autres contrôleurs doivent hériter de celui-ci
 */
abstract class BaseController {
    
    protected $viewPath;
    protected $db;
    
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Calculate viewPath directly - BaseController is in app/Controllers/
        // Go up two levels to project root, then into Views folder
        $this->viewPath = dirname(dirname(__DIR__)) . '/Views';
        
        $this->db = Database::getConnection();
    }
    
    /**
     * Rendre une vue
     * 
     * @param string $view Chemin de la vue (ex: 'auth/login')
     * @param array $data Données à passer à la vue
     */
    protected function render($view, $data = []) {
        $defaults = [
            'appName' => Config::APP_NAME,
            'appVersion' => Config::APP_VERSION,
            'appEnv' => Config::APP_ENV,
        ];
        $data = array_merge($defaults, $data);
        extract($data);
        $viewFile = $this->viewPath . '/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            throw new \Exception("Vue non trouvée: " . $viewFile);
        }
    }
    
    /**
     * Redirection HTTP avec message optionnel
     */
    protected function redirect($url, $message = null, $type = 'info') {
        if ($message) {
            $this->setFlash('message', $message, $type);
        }
        header("Location: " . $url);
        exit();
    }
    
    /**
     * Définir un message de session
     */
    protected function setFlash($key, $message, $type = 'info') {
        $_SESSION['flash'][$key] = [
            'message' => $message,
            'type' => $type
        ];
    }
    
    /**
     * Récupérer et supprimer un message flash
     */
    protected function getFlash($key) {
        if (isset($_SESSION['flash'][$key])) {
            $flash = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $flash;
        }
        return null;
    }
    
    /**
     * Vérifier si l'utilisateur est connecté
     */
    protected function isLoggedIn() {
        return isset($_SESSION['user']);
    }
    
    /**
     * Protéger une route (rediriger si non connecté)
     */
    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirect('index.php?action=login');
        }
    }

    /**
     * Vérifier que l'utilisateur est connecté ET a le bon rôle
     * Redirige vers le bon tableau de bord selon le rôle
     * 
     * @param array $allowedRoles Rôles autorisés (ex: ['client', 'admin'])
     */
    protected function checkLogin($allowedRoles = []) {
        if (!$this->isLoggedIn()) {
            $this->redirect('index.php?action=login');
        }

        $user = $_SESSION['user'];
        
        if (!empty($allowedRoles)) {
            $userRole = strtolower($user['role']);
            $allowed = array_map('strtolower', $allowedRoles);
            
            if (!in_array($userRole, $allowed)) {
                // Rediriger vers le tableau de bord approprié selon le rôle de l'utilisateur
                $dashboardUrl = $this->getDashboardUrlForRole($userRole);
                $this->redirect($dashboardUrl, 'Accès refusé: vous n\'avez pas les permissions nécessaires', 'danger');
            }
        }
    }

    /**
     * Alias de checkLogin pour vérifier l'accès avec un rôle spécifique
     * 
     * @param string|array $role Rôle(s) autorisé(s)
     */
    protected function checkAccess($role) {
        $roles = is_array($role) ? $role : [$role];
        $this->checkLogin($roles);
    }

    /**
     * Retourner l'URL du tableau de bord selon le rôle
     * 
     * @param string $role Rôle de l'utilisateur
     * @return string URL du tableau de bord
     */
    protected function getDashboardUrlForRole($role) {
        $role = strtolower($role);
        
        switch ($role) {
            case 'admin':
                return 'index.php?action=dashboard-admin';
            case 'employe':
            case 'employee':
                return 'index.php?action=dashboard-employe';
            case 'client':
            default:
                return 'index.php?action=dashboard-client';
        }
    }

    /**
     * Retourner une réponse JSON
     */
    protected function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Valider les données POST
     */
    protected function validate($data, $rules) {
        $errors = [];

        foreach ($rules as $field => $conditions) {
            $value = $data[$field] ?? '';
            
            if (in_array('required', $conditions) && empty($value)) {
                $errors[$field] = "Le champ {$field} est requis";
            }
            
            if (in_array('email', $conditions) && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "Veuillez fournir une adresse email valide";
            }
        }

        return $errors;
    }
}

