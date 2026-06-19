<?php
namespace App\Controllers;

use App\Models\User;

/**
 * Contrôleur d'authentification
 */
class AuthController extends BaseController {
    
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }
    
    /**
     * Afficher la page de connexion
     */
    public function showLogin() {
        $error = $this->getFlash('error');
        $this->render('auth/login', ['error' => $error ? $error['message'] : null]);
    }
    
    /**
     * Traiter la soumission du formulaire de connexion
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'client';
            
            $user = $this->userModel->checkLogin($email, $password, $role);
            
            if ($user) {
                $_SESSION['user'] = $user;
                $this->redirect('index.php?action=dashboard-' . $role);
            } else {
                $this->setFlash('error', 'Identifiants ou rôle incorrects.', 'danger');
                $error = $this->getFlash('error');
                $this->render('auth/login', ['error' => $error ? $error['message'] : null]);
            }
        }
    }
    
    /**
     * Afficher la page d'inscription
     */
    public function showRegister() {
        $error = $this->getFlash('error');
        $this->render('auth/registrer', ['error' => $error ? $error['message'] : null]);
    }
    
    /**
     * Traiter l'inscription d'un nouveau client
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars($_POST['Nom'] ?? '');
            $prenom = htmlspecialchars($_POST['Prenom'] ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $adresse = htmlspecialchars($_POST['adresse'] ?? 'Non spécifiée');
            $quartier = htmlspecialchars($_POST['quartier'] ?? 'Non spécifié');
            
            // Validation basique
            if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
                $this->setFlash('error', 'Tous les champs sont requis.', 'danger');
                $this->showRegister();
                return;
            }
            
            $result = $this->userModel->registerClient($nom, $prenom, $email, $password, $adresse, $quartier);
            
            if ($result) {
                // Auto-connexion immédiate après création du compte
                $_SESSION['user'] = [
                    'id' => $result,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'role' => 'client'
                ];
                $this->redirect('index.php?action=dashboard-client');
            } else {
                $this->setFlash('error', "L'adresse e-mail existe déjà ou une erreur est survenue.", 'danger');
                $this->showRegister();
            }
        }
    }
    
    /**
     * Déconnecter l'utilisateur
     */
    public function logout() {
        session_destroy();
        $this->redirect('index.php?action=login');
    }
}
