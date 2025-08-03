<?php
session_start();
include 'db_connect.php';

// Rediriger si l'utilisateur n'est pas connecté
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$user_role = $_SESSION['role'];

$error_message = '';
$success_message = '';

// Récupérer les informations complètes de l'utilisateur depuis la base de données
$stmt = $conn->prepare("SELECT username, role, created_at, password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();

if (!$user_data) {
    // Si l'utilisateur n'est pas trouvé (devrait pas arriver si session valide)
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// Traitement du formulaire de changement de mot de passe
if (isset($_POST['change_password'])) {
    $old_password = trim($_POST['old_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_new_password = trim($_POST['confirm_new_password']);

    if (empty($old_password) || empty($new_password) || empty($confirm_new_password)) {
        $error_message = 'Veuillez remplir tous les champs pour changer le mot de passe.';
    } elseif (!password_verify($old_password, $user_data['password'])) {
        $error_message = 'Ancien mot de passe incorrect.';
    } elseif ($new_password !== $confirm_new_password) {
        $error_message = 'Les nouveaux mots de passe ne correspondent pas.';
    } elseif (strlen($new_password) < 6) {
        $error_message = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
    } else {
        $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_new_password, $user_id);
        if ($stmt->execute()) {
            $success_message = 'Mot de passe mis à jour avec succès.';
        } else {
            $error_message = 'Erreur lors de la mise à jour du mot de passe.';
        }
        $stmt->close();
    }
}

// Traitement du formulaire de changement de nom d'utilisateur
if (isset($_POST['change_username'])) {
    $new_username = trim($_POST['new_username']);

    if (empty($new_username)) {
        $error_message = 'Veuillez entrer un nouveau nom d\'utilisateur.';
    } elseif ($new_username === $user_data['username']) {
        $error_message = 'Le nouveau nom d\'utilisateur est identique à l\'actuel.';
    } else {
        // Vérifier si le nouveau nom d'utilisateur existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $new_username, $user_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error_message = 'Ce nom d\'utilisateur est déjà pris.';
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
            $stmt->bind_param("si", $new_username, $user_id);
            if ($stmt->execute()) {
                $_SESSION['username'] = $new_username; // Mettre à jour la session
                $user_data['username'] = $new_username; // Mettre à jour les données affichées
                $success_message = 'Nom d\'utilisateur mis à jour avec succès.';
            } else {
                $error_message = 'Erreur lors de la mise à jour du nom d\'utilisateur.';
            }
        }
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Système RFID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- Assurez-vous que style.css est approprié ou utilisez indo.css -->
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-container">
            <a href="dashboard.php" class="logo">
                <i class="fas fa-id-card"></i>
                <span>RFID System</span>
            </a>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de Bord</span>
                </a>
                <a href="gestion_utilisateurs.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
                <a href="historique.php" class="nav-item">
                    <i class="fas fa-history"></i>
                    <span>Historique</span>
                </a>
                <a href="parametres.php" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a>
            </div>
            
            <div class="nav-right">
                <div class="user-menu">
                    <div class="user-profile">
                        <div class="user-avatar">AD</div>
                        <div class="user-info">
                            <span class="user-name"><?php echo htmlspecialchars($username); ?></span>
                            <span class="user-role"><?php echo htmlspecialchars($user_role); ?></span>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="dropdown-menu">
                        <a href="profil.php" class="dropdown-item active">
                            <i class="fas fa-user"></i> Mon profil
                        </a>
                        <a href="logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content profile-container">
        <div class="profile-header">
            <h1 class="page-title"><i class="fas fa-user-circle"></i> Mon Profil</h1>
        </div>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <div class="profile-grid">
            <!-- Section Informations Utilisateur -->
            <div class="profile-section profile-info">
                <div class="profile-avatar">
                    <div class="avatar-initials" id="userInitials"></div>
                </div>
                <h2><?php echo htmlspecialchars($user_data['username']); ?></h2>
                <span class="profile-badge"><?php echo htmlspecialchars($user_data['role']); ?></span>
                <div class="profile-details">
                    <div class="detail-item">
                        <i class="fas fa-user"></i>
                        <span>Nom d'utilisateur: <?php echo htmlspecialchars($user_data['username']); ?></span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-user-tag"></i>
                        <span>Rôle: <?php echo htmlspecialchars($user_data['role']); ?></span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Membre depuis: <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($user_data['created_at']))); ?></span>
                    </div>
                </div>
            </div>

            <!-- Section Changer le Mot de Passe -->
            <div class="profile-section">
                <h2>Changer le Mot de Passe</h2>
                <form action="profil.php" method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="old_password">Ancien mot de passe</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="old_password" name="old_password" required>
                            <button type="button" class="toggle-password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="new_password">Nouveau mot de passe</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="new_password" name="new_password" required>
                            <button type="button" class="toggle-password"><i class="fas fa-eye"></i></button>
                        </div>
                        <div class="password-strength"><div class="strength-bar"></div></div>
                        <span class="form-hint">Le mot de passe doit contenir au moins 6 caractères.</span>
                    </div>
                    <div class="form-group">
                        <label for="confirm_new_password">Confirmer le nouveau mot de passe</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirm_new_password" name="confirm_new_password" required>
                            <button type="button" class="toggle-password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="change_password" class="btn-primary">Mettre à jour le mot de passe</button>
                    </div>
                </form>
            </div>

            <!-- Section Changer le Nom d'utilisateur -->
            <div class="profile-section">
                <h2>Changer le Nom d'utilisateur</h2>
                <form action="profil.php" method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="new_username">Nouveau nom d'utilisateur</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="new_username" name="new_username" value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="change_username" class="btn-primary">Mettre à jour le nom d'utilisateur</button>
                    </div>
                </form>
            </div>

            <!-- Section Informations Admin (si ROLE ADMIN) -->
            <?php if ($user_role === 'ROLE ADMIN'): ?>
                <div class="profile-section profile-admin">
                    <h2><i class="fas fa-shield-alt"></i> Informations Administrateur</h2>
                    <p>En tant qu'administrateur, vous avez accès à des fonctionnalités de gestion avancées.</p>
                    <div class="admin-actions">
                        <a href="gestion_utilisateurs.php" class="admin-action">
                            <i class="fas fa-users-cog"></i> Gérer les utilisateurs
                        </a>
                        <!-- Ajoutez d'autres liens ou informations spécifiques à l'admin ici -->
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Script pour le menu déroulant (copié de dashboard.php)
        document.addEventListener('DOMContentLoaded', function() {
            const userMenu = document.querySelector('.user-menu');
            if (userMenu) {
                userMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.querySelector('.dropdown-menu').classList.toggle('show');
                });
            }

            document.addEventListener('click', function() {
                const dropdowns = document.querySelectorAll('.dropdown-menu');
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const username = "<?php echo htmlspecialchars($user_data['username']); ?>";
            const userInitialsElement = document.getElementById('userInitials');
            if (userInitialsElement && typeof getInitials === 'function') {
                userInitialsElement.textContent = getInitials(username);
            }
        });
    </script>
    <script src="profile.js"></script>
</body>
</html>