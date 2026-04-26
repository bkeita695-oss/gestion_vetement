<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['nom_categorie'])) {
    $nom = $_POST['nom_categorie'];

    $stmt = $pdo->prepare("INSERT INTO categories (nom) VALUES (?)");
    
    try {
        $stmt->execute([$nom]);
        header("Location: ../pages/categories.php");
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
} else {
    header("Location: ../pages/categories.php");
}
exit();
?>