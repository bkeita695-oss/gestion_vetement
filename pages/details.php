<?php
include '../config/db.php';

// On vérifie si 'id' existe dans l'URL (ex: details.php?id=5)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // On récupère les infos du vêtement
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();

    if (!$produit) {
        die("Erreur : Ce vêtement n'existe pas dans la base de données.");
    }
} else {
    // Si tu vois ce message, c'est que l'URL dans le navigateur n'a pas de "?id=..."
    die("Erreur : L'ID n'a pas été reçu par la page.");
}
?>

<h1>Détails de : <?php echo $produit['nom']; ?></h1>
<p>Prix : <?php echo $produit['prix']; ?> €</p>