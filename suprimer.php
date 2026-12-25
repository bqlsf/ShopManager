<?php
include ('database.php');
// var_dump($_POST);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
// var_dump($id);
if (!$id || $id < 1) exit('Identifiant invalide');
$stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
$stmt->execute([$id]);
if ($stmt->rowCount() === 0) {
http_response_code(404);
exit('Produit introuvable');
}
header('Location: categorie.php');





?>