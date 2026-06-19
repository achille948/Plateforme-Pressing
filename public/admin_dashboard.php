<?php
/**
 * Page de test admin avec vêtements
 * Affiche le contenu avec la session admin
 */

session_start();

try {
    $db = new PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Créer la session admin
    $stmt = $db->prepare("SELECT id, nom, prenom, email FROM Utilisateur WHERE LOWER(role) = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        $_SESSION['user'] = [
            'id' => (int)$admin['id'],
            'nom' => $admin['nom'],
            'prenom' => $admin['prenom'],
            'email' => $admin['email'],
            'role' => 'admin'
        ];
        $_SESSION['last_activity'] = time();
    }
    
    // Charger le contrôleur admin
    define('ROOT_PATH', dirname(dirname(__DIR__)));
    define('APP_PATH', ROOT_PATH . '/app');
    define('PUBLIC_PATH', ROOT_PATH . '/public');
    
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $base_dir = APP_PATH . '/';
        
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }
        
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        if (file_exists($file)) {
            require_once $file;
        }
    });
    
    require_once APP_PATH . '/helpers.php';
    require_once APP_PATH . '/Config/Config.php';
    
    use App\Controllers\AdminController;
    
    // Créer le contrôleur et afficher les vêtements
    $ctrl = new AdminController();
    
    echo "<style>";
    echo "body { font-family: Arial, sans-serif; margin: 20px; }";
    echo ".success { color: green; font-weight: bold; }";
    echo ".info { color: blue; }";
    echo "h1 { color: #333; }";
    echo "</style>";
    
    echo "<h1>✅ CONNEXION ADMIN RÉUSSIE</h1>";
    echo "<p class='success'>Connecté en tant que: " . $_SESSION['user']['nom'] . " " . $_SESSION['user']['prenom'] . "</p>";
    echo "<p class='info'>Email: " . $_SESSION['user']['email'] . "</p>";
    
    echo "<h2>📋 PAGES ACCESSIBLES</h2>";
    echo "<ul>";
    echo "<li><a href='index.php?action=admin-vetements'>🎽 Vêtements</a></li>";
    echo "<li><a href='index.php?action=admin-clients'>👥 Clients</a></li>";
    echo "<li><a href='index.php?action=admin-employes'>👨‍💼 Employés</a></li>";
    echo "<li><a href='index.php?action=admin-tarifs'>💰 Tarifs</a></li>";
    echo "</ul>";
    
    // Récupérer les données
    $stmt = $db->query("SELECT * FROM vetement ORDER BY type ASC");
    $vetements = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>📊 VÊTEMENTS EN BASE</h2>";
    if (empty($vetements)) {
        echo "<p>Aucun vêtement trouvé</p>";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Type</th><th>Catégorie</th><th>Actions</th></tr>";
        foreach ($vetements as $v) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($v['type']) . "</td>";
            echo "<td>" . htmlspecialchars($v['categorie'] ?? '') . "</td>";
            echo "<td>✏️ Modifier | 🗑️ Supprimer</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>
