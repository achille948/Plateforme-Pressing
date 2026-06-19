<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "? Connexion BD reussie\n\n";
    
    // Verifier les admins
    $stmt = $db->query("SELECT id, nom, prenom, email, role FROM Utilisateur WHERE role = 'admin' OR role = 'Admin' LIMIT 5");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($admins)) {
        echo "? Aucun administrateur trouve!\n";
        echo "\n?? Creer un admin de test?\n";
    } else {
        echo "? Administrateurs trouves:\n";
        foreach ($admins as $admin) {
            echo "   - {$admin['nom']} {$admin['prenom']} ({$admin['email']}) - Role: {$admin['role']}\n";
        }
    }
    
    // Verifier les utilisateurs
    $stmt = $db->query("SELECT COUNT(*) as total FROM Utilisateur");
    $count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\n?? Total utilisateurs: {$count['total']}\n";
    
} catch (Exception $e) {
    echo "? Erreur: " . $e->getMessage();
}
?>
