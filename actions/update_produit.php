<?php
// 1. Connexion à la base de données
include '../config/db.php';

// 2. On vérifie que le formulaire a bien été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération des données saisies dans le formulaire
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $description = $_POST['description'];

    try {
        // 3. Préparation de la requête SQL pour modifier le vêtement
        // On utilise des "?" pour la sécurité (évite les injections SQL)
        $sql = "UPDATE produits SET nom = ?, prix = ?, quantite = ?, description = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        // 4. Exécution avec les variables dans le BON ORDRE
        $stmt->execute([$nom, $prix, $quantite, $description, $id]);

        // 5. Redirection vers la liste des produits après le succès
        header("Location: ../pages/produits.php?status=success");
        exit();

    } catch (PDOException $e) {
        // Si ça plante, on affiche l'erreur pour comprendre pourquoi
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }

} else {
    // Si quelqu'un essaie d'accéder au fichier directement sans le formulaire
    header("Location: ../index.php");
    exit();
}