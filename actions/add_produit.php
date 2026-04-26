<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération des données
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $description = $_POST['description'];
    $categorie_id = $_POST['categorie_id'];

    // Préparation de la requête d'insertion
    $sql = "INSERT INTO produits (nom, prix, quantite, description, categorie_id) 
            VALUES (:nom, :prix, :quantite, :description, :categorie_id)";
    
    $stmt = $pdo->prepare($sql);

    // Exécution
    try {
        $stmt->execute([
            ':nom' => $nom,
            ':prix' => $prix,
            ':quantite' => $quantite,
            ':description' => $description,
            ':categorie_id' => $categorie_id
        ]);
        
        // Redirection vers la liste des produits après succès
        header("Location: ../pages/produits.php?msg=success");
    } catch (PDOException $e) {
        die("Erreur lors de l'ajout : " . $e->getMessage());
    }
} else {
    // Si on essaie d'accéder au fichier directement
    header("Location: ../pages/ajouter.php");
}
exit();
?>