<?php
include 'db_connect.php';
session_start();

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation basique (à remplacer par une authentification réelle)
    if (!empty($username) && !empty($password)) {
        // Requête préparée pour plus de sécurité
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Vérifier le mot de passe haché
            if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
            }
        } else {
            $error_message = 'Identifiants incorrects. Veuillez réessayer.';
        }
    } else {
        $error_message = 'Identifiants incorrects. Veuillez réessayer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Système RFID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="indo.css">
    <link rel="icon" href="assets/favicon.ico" type="image/x-icon">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Logo RFID" class="logo">
            </div>
            <div class="system-info">
                <h1>Système de Gestion RFID</h1>
                <p>Solution complète pour le suivi et la gestion des actifs via technologie RFID</p>
            </div>
            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Sécurité renforcée</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-bolt"></i>
                    <span>Performance optimale</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Analyses en temps réel</span>
                </div>
            </div>
        </div>
        <div class="login-right">
            <div class="login-card">
                <div class="login-header">
                    <i class="fas fa-id-card"></i>
                    <h2>Connexion</h2>
                    <p>Veuillez entrer vos identifiants pour accéder au système</p>
                </div>
                <form action="index.php" method="POST" class="login-form">
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="username">Nom d'utilisateur</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" placeholder="Entrez votre nom d'utilisateur" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                            <button type="button" class="toggle-password" aria-label="Afficher le mot de passe">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember"> Se souvenir de moi
                        </label>
                        <a href="forgot-password.php" class="forgot-password">Mot de passe oublié ?</a>
                    </div>
                    <button type="submit" class="btn-login">
                        <span>Se connecter</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
                <div class="login-footer">
                    <p>Nouveau sur la plateforme ? <a href="register.php">Créer un compte</a></p>
                    <p class="version">Version 2.1.0</p>
                </div>
            </div>
        </div>
    </div>
    <script src="indo.js"></script>
</body>
</html>