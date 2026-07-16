<?php
// 1. On démarre la session globalement si elle n'est pas déjà lancée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. On centralise les identifiants de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'ma_biblioteque');
define('DB_USER', 'root');
define('DB_PASS', 'Tchepe2004@');

try {
    // 3. Initialisation unique de l'instance PDO
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", 
        DB_USER, 
        DB_PASS
    );
    // Activation des alertes sous forme d'exceptions pour intercepter les erreurs (comme les doublons)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Si la bdd crash, on bloque proprement avant d'exécuter le reste de l'application
    die("Erreur critique de connexion à la base de données : " . $e->getMessage());
}
?>