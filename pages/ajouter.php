<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Vêtement</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-save { background-color: #28a745; color: white; border: none; cursor: pointer; padding: 10px 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Ajouter un nouveau vêtement</h2>
        <form action="../actions/add_produit.php" method="POST">
            <div class="form-group">
                <label>Nom du produit</label>
                <input type="text" name="nom" required placeholder="Ex: Chemise en lin">
            </div>

            <div class="form-group">
                <label>Catégorie</label>
                <select name="categorie_id">
                    <?php
                    $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
                    foreach ($categories as $cat) {
                        echo "<option value='{$cat['id']}'>{$cat['nom']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Prix (€)</label>
                <input type="number" step="0.01" name="prix" required>
            </div>

            <div class="form-group">
                <label>Quantité en stock</label>
                <input type="number" name="quantite" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-save">Enregistrer le vêtement</button>
            <a href="produits.php" style="margin-left:10px;">Annuler</a>
        </form>
    </div>
</body>
</html>