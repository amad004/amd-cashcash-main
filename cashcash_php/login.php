<?php
session_start();

// Si l'utilisateur est déjà connecté, on le redirige vers le tableau de bord
if (isset($_SESSION['employe_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CashCash</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-light);
        }

        .login-box {
            background-color: var(--white);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: inherit;
            font-size: 15px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .btn-block {
            width: 100%;
        }

        .error-message {
            color: #dc2626;
            /* Rouge d'erreur */
            background-color: #fee2e2;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div class="logo justify-center" style="justify-content: center; margin-bottom: 10px;">
                    <span class="logo-text">CashCash</span>
                </div>
                <h2>Connexion</h2>
                <p style="color: var(--text-light); font-size: 14px;">Connectez-vous à votre espace (Matricule)</p>
            </div>

            <?php
            if (isset($_SESSION['error_message'])) {
                echo '<div class="error-message">' . $_SESSION['error_message'] . '</div>';
                unset($_SESSION['error_message']); // On efface le message après l'avoir affiché
            }
            ?>

            <form action="auth.php" method="POST">
                <div class="form-group">
                    <label for="matricule">Matricule Employé</label>
                    <input type="number" id="matricule" name="matricule" class="form-control" required
                        placeholder="Ex: 1">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" required
                        placeholder="Votre mot de passe">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" style="color: var(--primary-color); font-size: 14px;">Retour à l'accueil</a>
            </div>
        </div>
    </div>

</body>

</html>