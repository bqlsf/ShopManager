<?php
$servername = "localhost";
$dbname = "shopmanager";
$username = "root";
$password = ''; // A adapter a ton environnement local
try {
$pdo = new PDO( "mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
http_response_code(500);
exit('Connexion impossible.');
}

// require __DIR__ . '/database.php';
// echo 'Connexion OK';
?>