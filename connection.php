<?php
/* =============================================
   connection.php — Connexion base de données
   ============================================= */

define('DB_HOST', 'localhost');
define('DB_NAME', 'quincaillerie_pro');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $con = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:30px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:20px;">
        ❌ <strong>Erreur de connexion à la base de données</strong><br><br>
        ' . $e->getMessage() . '<br><br>
        Vérifie que XAMPP est lancé et que la base de données <strong>' . DB_NAME . '</strong> existe.
    </div>');
}
