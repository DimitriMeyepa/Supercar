<?php
require 'config/config.php';

try {
    // Récupérer tous les admins
    $stmt = $pdo->query("SELECT id_admin, password_admin FROM admin");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updated = 0;
    
    foreach ($admins as $admin) {
        // Vérifier si le mot de passe n'est pas déjà hashé
        // Un hash bcrypt commence par $2y$ et fait 60 caractères
        if (strlen($admin['password_admin']) != 60 || substr($admin['password_admin'], 0, 4) != '$2y$') {
            // Hasher le mot de passe existant
            $hashed_password = password_hash($admin['password_admin'], PASSWORD_DEFAULT);
            
            // Mettre à jour dans la base de données
            $updateStmt = $pdo->prepare("UPDATE admin SET password_admin = :password WHERE id_admin = :id");
            $updateStmt->execute([
                'password' => $hashed_password,
                'id' => $admin['id_admin']
            ]);
            
            $updated++;
            echo "Mot de passe mis à jour pour l'admin ID: " . $admin['id_admin'] . "<br>";
        }
    }
    
    echo "<br>Migration terminée ! $updated administrateur(s) mis à jour.";
    
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>