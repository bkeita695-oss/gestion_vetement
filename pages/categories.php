<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Catégories</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Catégories de Vêtements</h1>
        <a href="produits.php" class="btn btn-details">Retour aux produits</a>

        <div style="margin-top: 20px; background: #eee; padding: 15px; border-radius: 5px;">
            <h3>Ajouter une nouvelle catégorie</h3>
            <form action="../actions/add_categorie.php" method="POST">
                <input type="text" name="nom_categorie" placeholder="Nom de la catégorie (ex: Vestes)" required style="width: 70%;">
                <button type="submit" class="btn btn-update">Ajouter</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom de la catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM categories");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nom']}</td>
                        <td>
                            <a href='../actions/delete_categorie.php?id={$row['id']}' class='btn btn-delete' onclick='return confirm(\"Supprimer cette catégorie ?\")'>Supprimer</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>