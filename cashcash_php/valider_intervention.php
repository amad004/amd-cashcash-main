<?php
session_start();
require_once 'db.php';

// Vérification de sécurité
if (!isset($_SESSION['employe_role']) || $_SESSION['employe_role'] !== 'technicien') {
    header("Location: dashboard.php");
    exit();
}

$id_intervention = $_GET['id'] ?? null;
$matricule_technicien = $_SESSION['employe_id'];

if ($id_intervention) {
    try {
        // On s'assure que l'intervention appartient bien à ce technicien pour des raisons de sécurité
        $stmt = $pdo->prepare("UPDATE intervention SET etat = 'terminee' WHERE numero_intervent = :id AND matricule_technicien = :matricule");
        $stmt->execute([
            'id' => $id_intervention,
            'matricule' => $matricule_technicien
        ]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success_msg'] = "L'intervention #$id_intervention a été validée avec succès.";
        } else {
            $_SESSION['error_msg'] = "Impossible de valider cette intervention. Elle n'existe pas ou ne vous est pas assignée.";
        }
    } catch (\PDOException $e) {
        $_SESSION['error_msg'] = "Erreur SQL : " . $e->getMessage();
    }
}

header("Location: liste_interventions.php");
exit();
?>
