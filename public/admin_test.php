<?php
/**
 * Test d'accès aux pages admin
 * Simule une connexion admin
 */

session_start();

try {
    // Connexion à la BD
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>🔐 TEST CONNEXION ADMIN</h1>\n";
    
    // Récupérer un admin
    $stmt = $db->prepare("SELECT id, nom, prenom, email FROM Utilisateur WHERE LOWER(role) = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin) {
        die("<p style='color:red'>❌ Aucun admin trouvé</p>");
    }
    
    echo "<p><strong>Admin trouvé:</strong></p>";
    echo "<ul>";
    echo "<li>ID: {$admin['id']}</li>";
    echo "<li>Nom: {$admin['nom']} {$admin['prenom']}</li>";
    echo "<li>Email: {$admin['email']}</li>";
    echo "</ul>";
    
    // Créer une fausse session admin
    $_SESSION['user'] = [
        'id' => $admin['id'],
        'nom' => $admin['nom'],
        'prenom' => $admin['prenom'],
        'email' => $admin['email'],
        'role' => 'admin'
    ];
    
    echo "<p><strong>✅ Session admin créée</strong></p>";
    echo "<p>Session['user']: " . json_encode($_SESSION['user']) . "</p>";
    
    // Charger les données des pages admin
    echo "<h2>📋 DONNÉES ADMIN</h2>";
    
    // Vêtements
    $stmt = $db->query("SELECT COUNT(*) as total FROM vetement");
    $vet = $stmt->fetch();
    echo "<p>✅ Vêtements: <strong>{$vet['total']}</strong> types</p>";
    
    // Clients
    $stmt = $db->query("SELECT COUNT(*) as total FROM Client");
    $cli = $stmt->fetch();
    echo "<p>✅ Clients: <strong>{$cli['total']}</strong> clients</p>";
    
    // Employés
    $stmt = $db->query("SELECT COUNT(*) as total FROM Employer");
    $emp = $stmt->fetch();
    echo "<p>✅ Employés: <strong>{$emp['total']}</strong> employés</p>";
    
    // Services/Tarifs
    $stmt = $db->query("SELECT COUNT(*) as total FROM Service");
    $srv = $stmt->fetch();
    echo "<p>✅ Services: <strong>{$srv['total']}</strong> services</p>";
    
    echo "<h2>✅ PAGES ACCESSIBLES</h2>";
    echo "<ul>";
    echo "<li><a href='index.php?action=admin-vetements'>🎽 Vêtements</a></li>";
    echo "<li><a href='index.php?action=admin-clients'>👥 Clients</a></li>";
    echo "<li><a href='index.php?action=admin-employes'>👨‍💼 Employés</a></li>";
    echo "<li><a href='index.php?action=admin-tarifs'>💰 Tarifs</a></li>";
    echo "</ul>";
    
    echo "<h2>📊 RÉSUMÉ</h2>";
    echo "<p><strong>Statut:</strong> ✅ Prêt pour les tests</p>";
    echo "<p><strong>Suggestions:</strong></p>";
    echo "<ol>";
    echo "<li>Connectez-vous avec: <code>admin@test.com</code></li>";
    echo "<li>Puis accédez aux pages admin listées ci-dessus</li>";
    echo "<li>Cliquez sur les boutons 'Ajouter' pour ouvrir les modals</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>
