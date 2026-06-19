<?php
/**
 * Tester la recherche admin
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    session_start();
    
    // Créer une session admin
    $_SESSION['user'] = [
        'id' => 1,
        'nom' => 'Admin',
        'prenom' => 'Test',
        'email' => 'admin@test.com',
        'role' => 'admin'
    ];
    
    // Charger l'autoloader et les dépendances
    define('ROOT_PATH', dirname(dirname(__DIR__)));
    define('APP_PATH', ROOT_PATH . '/app');
    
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
    
    require_once APP_PATH . '/Config/Config.php';
    
    echo "<h1>🧪 TEST RECHERCHE ADMIN</h1>";
    echo "<hr>";
    
    // Tester le contrôleur
    use App\Controllers\SearchController;
    
    echo "<p>✅ SearchController importé</p>";
    
    // Tester une recherche
    $_GET['q'] = 'test';
    $_GET['action'] = 'admin-search';
    
    $ctrl = new SearchController();
    echo "<p>✅ SearchController instancié</p>";
    
    // Tester la méthode search
    ob_start();
    $ctrl->search();
    $output = ob_get_clean();
    
    echo "<p>✅ Méthode search() appelée</p>";
    echo "<pre>";
    echo htmlspecialchars($output);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<h2 style='color:red'>❌ ERREUR</h2>";
    echo "<pre style='color:red;background:#fee;padding:10px;border-radius:5px'>";
    echo $e->getMessage() . "\n\n";
    echo $e->getTraceAsString();
    echo "</pre>";
}
?>
