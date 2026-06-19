<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verifier les admins
    $stmt = $db->query("SELECT id, nom, prenom, email, role FROM Utilisateur WHERE LOWER(role) = 'admin' LIMIT 10");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($admins)) {
        echo "? Aucun administrateur trouve dans la base!\n";
        echo json_encode(['status' => 'no_admin', 'admins' => []]);
    } else {
        echo "? Administrateurs trouves:\n";
        echo json_encode(['status' => 'found', 'admins' => $admins]);
    }
} catch (Exception $e) {
    echo "? Erreur: " . $e->getMessage();
}
?>
