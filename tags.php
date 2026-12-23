<?php
include('database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
var_dump($_POST);
$nom = $_POST['nom'];

$stm = $pdo->prepare(
    'INSERT INTO tags (nom) VALUES (?)'
);

$stm->execute([$nom]);
}


  $tags =$pdo->query('SELECT * FROM categories');
    $tag= $tags->fetchAll(PDO:: FETCH_ASSOC);
// var_dump($tag);
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des tags</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>ShopManager</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="categories.php">Catégories</a>
    <a href="tags.php" class="active">Tags</a>
    <a href="#">Produits</a>
</div>

<main class="main-content">

    <header>
        <h1>Gestion des tags</h1>
        <p>Organiser les produits avec des mots-clés.</p>
    </header>

    <section class="form-container">
        <h2>Ajouter un tag</h2>

        <form action="tags.php" method="POST">

            <label for="nom">Nom du tag</label>
            <input type="text" id="nom" name="nom"
                   placeholder="Ex : Promotion" required>

            <button type="submit">Ajouter tag</button>

        </form>
    </section>

    <section class="table-container">
        <h2>Liste des tags</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom du tag</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php
                 foreach($tag as $tag){
                    ?>
                <tr>
                    <td><?php echo($tag['id'])?></td>
                    <td><?php echo($tag['nom'])?></td>
                    <td>
                        <button class="edit">Modifier</button>
                        <button class="delete">Supprimer</button>
                    </td>
                </tr>

                <?php
                 }
                 ?>
            </tbody>
        </table>
    </section>

</main>

</body>
</html>
