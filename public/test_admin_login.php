<?php
session_start();

try {
    // Connexion BD
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Recuperer l'admin
    $stmt = $db->prepare("SELECT id, nom, prenom, email, role FROM Utilisateur WHERE LOWER(email) = ? AND LOWER(role) = 'admin'");
    $stmt->execute(['admin@test.com']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin) {
        die("? Admin non trouve");
    }
    
    // Simuler la connexion en creant une session
    $_SESSION['user'] = [
        'id' => $admin['id'],
        'nom' => $admin['nom'],
        'prenom' => $admin['prenom'],
        'email' => $admin['email'],
        'role' => $admin['role']
    ];
    
    echo "? Session admin creee\n";
    echo "ID: {$admin['id']}\n";
    echo "Nom: {$admin['nom']} {$admin['prenom']}\n";
    echo "Email: {$admin['email']}\n";
    echo "Role: {$admin['role']}\n\n";
    
    // Verifier l'acces aux pages
    echo "?? Test d'acces aux pages admin:\n";
    
    // Creer le controleur pour tester
    require_once __DIR__ . '/../app/Autoloader.php';
    require_once __DIR__ . '/../app/Config/Config.php';
    
    use App\Controllers\AdminController;
    
    try {
        $admin_ctrl = new AdminController();
        echo "? AdminController instancie avec succes\n";
    } catch (Exception $e) {
        echo "?? Erreur: " . $e->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    die("? Erreur: " . $e->getMessage());
}
?>
