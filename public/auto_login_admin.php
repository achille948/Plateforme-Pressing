<?php
/**
 * Auto-Login Helper
 * Crée une session admin sécurisée pour tester les pages
 */

session_start();

try {
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Récupérer un admin
    $stmt = $db->prepare("SELECT id, nom, prenom, email FROM Utilisateur WHERE LOWER(role) = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        // Créer la session admin
        $_SESSION['user'] = [
            'id' => (int)$admin['id'],
            'nom' => $admin['nom'],
            'prenom' => $admin['prenom'],
            'email' => $admin['email'],
            'role' => 'admin'
        ];
        
        // Rediriger vers la page des vêtements
        header('Location: index.php?action=admin-vetements');
        exit;
    } else {
        echo "❌ Aucun admin trouvé. Veuillez créer un compte admin.";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>
