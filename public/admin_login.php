<?php
/**
 * Point d'entrée direct pour une session administrateur locale.
 *
 * Ce fichier sert de raccourci de développement pour ouvrir le tableau de bord
 * admin sans passer par le formulaire de connexion.
 */

session_start();

require_once __DIR__ . '/../app/Autoloader.php';

use App\Models\User;

try {
    $userModel = new User();

    // Utilise le compte démo déjà prévu dans le modèle utilisateur.
    $admin = $userModel->checkLogin('tassimoachille@gmail.com', '963852741', 'admin');

    if (!$admin) {
        throw new Exception('Impossible de créer la session administrateur.');
    }

    $_SESSION['user'] = $admin;
    $_SESSION['last_activity'] = time();

    header('Location: index.php?action=dashboard-admin');
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo 'Erreur de connexion admin: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>
