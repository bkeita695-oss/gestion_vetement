<?php 
include '../config/db.php'; 

// 1. Récupérer les infos actuelles du produit
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
    
    if (!$produit) { die("Produit introuvable."); }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier - <?php echo $produit['nom']; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Modifier le vêtement</h2>
        <form action="../actions/update_produit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $produit['id']; ?>">

            <label>Nom</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($produit['nom']); ?>" required>

            <label>Prix (€)</label>
            <input type="number" step="0.01" name="prix" value="<?php echo $produit['prix']; ?>" required>

            <label>Quantité</label>
            <input type="number" name="quantite" value="<?php echo $produit['quantite']; ?>" required>

            <label>Description</label>
            <textarea name="description"><?php echo htmlspecialchars($produit['description']); ?></textarea>

            <button type="submit" class="btn btn-update" style="border:none; cursor:pointer; margin-top:10px;">Mettre à jour</button>
            <a href="produits.php">Annuler</a>
        </form>
    </div>
</body>
</html>