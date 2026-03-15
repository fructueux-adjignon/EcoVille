<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifiant = htmlspecialchars($_POST['identifiant']);
    $password = $_POST['password'];
    
    $errors = [];
    
    if (empty($identifiant) || empty($password)) {
        $errors[] = "Tous les champs sont requis";
    }
    
    if (empty($errors)) {
        // Chercher l'utilisateur par email ou téléphone
        $stmt = $conn->prepare("
            SELECT id, nom, prenom, email, ville, mot_de_passe, points 
            FROM utilisateurs 
            WHERE email = ? OR telephone = ?
        ");
        $stmt->execute([$identifiant, $identifiant]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_ville'] = $user['ville'];
            $_SESSION['user_points'] = $user['points'];
            
            header("Location: profil.php");
            exit();
        } else {
            $errors[] = "Identifiants incorrects";
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: connexion.html");
        exit();
    }
}
?>