<?php

include ('database.php');
$tag =$pdo->query('SELECT * FROM tags');
$tag= $tag->fetchAll(PDO:: FETCH_ASSOC);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
var_dump($_POST);
$nom = $_POST['nom'];

$stm = $pdo->prepare('INSERT INTO tags (nom) VALUES (?)');
$stm->execute([$nom]);
 header('Location:tags.php');

}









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
   foreach($tag as $tags){
       ?>
       <tr>
                    <td>
                  <?php echo($tags['id']);?>
                    </td>
                    
                    <td>
                      <?php echo($tags['nom']);?>
                    </td>
                    
                   <td>
                     <form method="POST" action="suprtag.php">
<input type="hidden" name="id" value="<?= (int)$tags['id'] ?>">
<button type="submit">Supprimer</button>
</form>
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
