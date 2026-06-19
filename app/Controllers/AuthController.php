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
        $this->render('auth/connexion', ['error' => $error ? $error['message'] : null]);
    }
    
    /**
     * Traiter la soumission du formulaire de connexion
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->checkLogin($email, $password);

            if ($user) {
                $_SESSION['user'] = $user;
                $_SESSION['last_activity'] = time();
                $this->redirect('index.php?action=tableau-' . $user['role']);
            } else {
                $this->setFlash('error', 'Identifiants incorrects. Vérifiez votre adresse e-mail et votre mot de passe.', 'danger');
                $this->showLogin();
            }
        }
    }
    
    /**
     * Afficher la page d'inscription
     */
    public function showRegister() {
        $error = $this->getFlash('error');
        $this->render('auth/inscription', ['error' => $error ? $error['message'] : null]);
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
            
            // Vérifier si le résultat est un tableau d'erreur
            if (is_array($result) && isset($result['error'])) {
                $this->setFlash('error', $result['error'], 'danger');
                $this->showRegister();
                return;
            }
            
            if ($result && is_numeric($result)) {
                // Se connecter automatiquement avec les données de la BD
                $user = $this->userModel->checkLogin($email, $password, 'client');
                
                if ($user) {
                    $_SESSION['user'] = $user;
                    $_SESSION['last_activity'] = time();
                    $this->redirect('index.php?action=tableau-client');
                } else {
                    // Fallback si checkLogin échoue (ne devrait pas arriver ici)
                    $_SESSION['user'] = [
                        'id' => $result,
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'email' => $email,
                        'role' => 'client'
                    ];
                    $_SESSION['last_activity'] = time();
                    $this->redirect('index.php?action=tableau-client');
                }
            } else {
                $this->setFlash('error', "Une erreur est survenue lors de l'enregistrement. Veuillez réessayer.", 'danger');
                $this->showRegister();
            }
        }
    }
    
    /**
     * Ajouter un nouvel administrateur (depuis le dashboard admin)
     */
    public function registerAdmin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars($_POST['nom'] ?? '');
            $prenom = htmlspecialchars($_POST['prenom'] ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            
            // Validation basique
            if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
                $this->setFlash('error', 'Tous les champs sont requis.', 'danger');
                $this->redirect('index.php?action=dashboard-admin');
                return;
            }
            
            // Vérifier si l'email existe déjà
            if ($this->userModel->emailExists($email)) {
                $this->setFlash('error', "Cet email existe déjà.", 'danger');
                $this->redirect('index.php?action=dashboard-admin');
                return;
            }
            
            $result = $this->userModel->registerAdmin($nom, $prenom, $email, $password);
            
            if ($result) {
                $this->setFlash('success', "Administrateur ajouté avec succès.", 'success');
            } else {
                $this->setFlash('error', "Erreur lors de l'ajout de l'administrateur.", 'danger');
            }
            
            $this->redirect('index.php?action=dashboard-admin');
        }
    }
    
    /**
     * Ajouter un nouvel employé (depuis le dashboard admin)
     */
    public function registerEmploye() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars($_POST['nom'] ?? '');
            $prenom = htmlspecialchars($_POST['prenom'] ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $poste = htmlspecialchars($_POST['poste'] ?? 'Employé');
            
            // Validation basique
            if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
                $this->setFlash('error', 'Tous les champs sont requis.', 'danger');
                $this->redirect('index.php?action=dashboard-admin');
                return;
            }
            
            // Vérifier si l'email existe déjà
            if ($this->userModel->emailExists($email)) {
                $this->setFlash('error', "Cet email existe déjà.", 'danger');
                $this->redirect('index.php?action=dashboard-admin');
                return;
            }
            
            $result = $this->userModel->registerEmploye($nom, $prenom, $email, $password, $poste);
            
            if ($result) {
                $this->setFlash('success', "Employé ajouté avec succès.", 'success');
            } else {
                $this->setFlash('error', "Erreur lors de l'ajout de l'employé.", 'danger');
            }
            
            $this->redirect('index.php?action=dashboard-admin');
        }
    }
    
    /**
     * Déconnecter l'utilisateur
     */
    public function logout() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
        }

        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 9000, '/');
        }

        $this->redirect('index.php?action=connexion');
    }
}
