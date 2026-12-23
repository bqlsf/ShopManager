<?php
include ('database.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
var_dump($_POST);
$nom = $_POST['nom'];

$stm = $pdo->prepare(
    'INSERT INTO categories (nom) VALUES (?)'
);

$stm->execute([$nom]);
}
    $categorie =$pdo->query('SELECT * FROM categories');
    $categories= $categorie->fetchAll(PDO:: FETCH_ASSOC);
  


    ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

<div class="sidebar">
    <h2>ShopManager</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="categories.php" class="active">Catégories</a>
    <a href="tags.php">Tags</a>
    <a href="produit.php">Produits</a>
</div>

<main class="main-content">

    <header>
        <h1>Gestion des catégories</h1>
        <p>Ajouter et organiser les catégories des produits.</p>
    </header>

    <section class="form-container">
        <h2>Ajouter une catégorie</h2>

        <form action="categorie.php" method="POST">

            <label for="nom">Nom de la catégorie</label>
            <input type="text" id="nom" name="nom"
                   placeholder="Ex : Informatique" required>


            <button type="submit">Ajouter catégorie</button>
               
        </form>

    </section>

    <section class="table-container">
        <h2>Liste des catégories</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
               </thead>
               
               <tbody>
                   <?php
   foreach($categories as $categorie){
       ?>
       <tr>
                    <td>
                  <?php echo($categorie['id']);?>
                    </td>
                    
                    <td>
                      <?php echo($categorie['nom']);?>
                    </td>
                    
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

