<?php
session_start();

// Inclure les fichiers nécessaires
require_once __DIR__ . '/../app/Config/Config.php';
require_once __DIR__ . '/../app/Config/Database.php';

try {
    $db = \App\Config\Database::getConnection();

    // Vérifier si la colonne existe
    $sql = "SHOW COLUMNS FROM Utilisateur LIKE 'photo_profil'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $columnExists = $stmt->fetch();

    if ($columnExists) {
        echo "<p style='color:green'>✓ La colonne 'photo_profil' existe déjà dans la table Utilisateur</p>";
    } else {
        // Ajouter la colonne
        $sql = "ALTER TABLE Utilisateur ADD COLUMN photo_profil VARCHAR(255) NULL DEFAULT NULL AFTER password";
        $db->exec($sql);
        echo "<p style='color:green'>✓ Colonne 'photo_profil' ajoutée avec succès à la table Utilisateur</p>";
    }

    echo "<p><a href='index.php?action=profile'>Retourner au profil</a></p>";

} catch (Exception $e) {
    echo "<p style='color:red'>✗ Erreur: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
