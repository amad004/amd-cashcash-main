<?php
require_once 'db.php';

try {
    $matricule = 999;
    $nom = 'Admin';
    $prenom = 'Test';
    $role = 'gestionnaire'; 
    $mot_de_passe = password_hash('1234', PASSWORD_DEFAULT);

    // Vérifier si l'utilisateur existe déjà
    $stmt = $pdo->prepare("SELECT * FROM employe WHERE matricule = ? OR Matricule = ?");
    $stmt->execute([$matricule, $matricule]);
    
    if ($stmt->fetch()) {
        echo "<h1>Le compte existe déjà !</h1>";
        echo "<p>Vous pouvez vous connecter avec le matricule <strong>999</strong> et le mot de passe <strong>1234</strong>.</p>";
        echo "<a href='login.php'>Aller à la page de connexion</a>";
        exit;
    }

    // Tenter l'insertion en snake_case
    try {
        $stmt = $pdo->prepare("INSERT INTO employe (matricule, nom_employe, prenom_employe, role, mot_de_passe) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$matricule, $nom, $prenom, $role, $mot_de_passe]);
    } catch (\PDOException $e) {
        // Si l'erreur est liée à une colonne introuvable, tenter l'insertion en CamelCase
        if (strpos($e->getMessage(), "Unknown column") !== false) {
             $stmt = $pdo->prepare("INSERT INTO employe (Matricule, NomEmploye, PrenomEmploye, Role, MotDePasse) VALUES (?, ?, ?, ?, ?)");
             $stmt->execute([$matricule, $nom, $prenom, $role, $mot_de_passe]);
        } else {
             throw $e; // Relancer l'erreur si c'est autre chose
        }
    }

    echo "<h1>Succès !</h1>";
    echo "<p>L'utilisateur test a été créé avec succès dans la base de données.</p>";
    echo "<ul>";
    echo "<li><strong>Matricule :</strong> 999</li>";
    echo "<li><strong>Mot de passe :</strong> 1234</li>";
    echo "<li><strong>Rôle :</strong> Gestionnaire</li>";
    echo "</ul>";
    echo "<a href='login.php'>Aller à la page de connexion</a>";

} catch (\PDOException $e) {
    echo "<h1>Erreur Base de Données</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
