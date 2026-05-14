<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = $_POST['matricule'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($matricule) || empty($password)) {
        $_SESSION['error_message'] = "Veuillez remplir tous les champs.";
        header("Location: login.php");
        exit();
    }

    try {
        // Recherche de l'employé par son matricule
        $stmt = $pdo->prepare("SELECT * FROM employe WHERE matricule = :matricule");
        $stmt->execute(['matricule' => $matricule]);
        $employe = $stmt->fetch();

        // Vérification du mot de passe avec password_verify
        $db_password = $employe['MotDePasse'] ?? $employe['mot_de_passe'] ?? '';
        
        if ($employe && password_verify($password, $db_password)) {
            // Connexion réussie, création des variables de session
            $_SESSION['employe_id'] = $employe['Matricule'] ?? $employe['matricule'];
            $_SESSION['employe_nom'] = $employe['NomEmploye'] ?? $employe['nom_employe'];
            $_SESSION['employe_prenom'] = $employe['PrenomEmploye'] ?? $employe['prenom_employe'];
            $_SESSION['employe_role'] = $employe['Role'] ?? $employe['role'];

            // Redirection vers le tableau de bord
            header("Location: dashboard.php");
            exit();
        } else {
            // Identifiants incorrects
            $_SESSION['error_message'] = "Matricule ou mot de passe incorrect.";
            header("Location: login.php");
            exit();
        }
    } catch (\PDOException $e) {
        $_SESSION['error_message'] = "Erreur de base de données : " . $e->getMessage();
        header("Location: login.php");
        exit();
    }
} else {
    // Si la page est accédée sans passer par le formulaire (méthode GET)
    header("Location: login.php");
    exit();
}
?>