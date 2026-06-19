<?php
/**
 * Récupérer les infos admin et essayer la connexion
 */

try {
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Récupérer les infos admin
    $stmt = $db->prepare("SELECT id, nom, prenom, email, role FROM Utilisateur WHERE LOWER(role) = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin) {
        die("❌ Aucun admin trouvé");
    }
    
    echo "ADMIN FOUND\n";
    echo "ID: " . $admin['id'] . "\n";
    echo "Nom: " . $admin['nom'] . "\n";
    echo "Prenom: " . $admin['prenom'] . "\n";
    echo "Email: " . $admin['email'] . "\n";
    echo "Role: " . $admin['role'] . "\n";
    
    // Vérifier les colonnes disponibles pour le mot de passe
    $columns = $db->query("DESCRIBE Utilisateur")->fetchAll();
    echo "\n\nCOLONNES:\n";
    foreach ($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>
