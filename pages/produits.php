<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Vêtements</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gestion des Vêtements</h1>
        <div class="actions-top">
            <a href="ajouter.php" class="btn btn-add">Ajouter un vêtement</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM produits");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nom']}</td>
                        <td>{$row['prix']} €</td>
                        <td>{$row['quantite']}</td>
                        <td>
                            <a href='details.php?id={$row['id']}' class='btn btn-details'>Détails</a>
                            <a href='modifier.php?id={$row['id']}' class='btn btn-update'>Modifier</a>
                            <a href='../actions/delete_produit.php?id={$row['id']}' class='btn btn-delete' onclick='return confirm(\"Supprimer ?\")'>Supprimer</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>