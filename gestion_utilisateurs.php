<?php
// Inclure la connexion à la base de données

include 'db_connect.php';

// Initialiser les variables pour le formulaire
$user_id = '';
$uid = '';
$nom = '';
$prenom = '';
$poste = '';
$edit_mode = false;

// --- TRAITEMENT DES ACTIONS POST ---

// AJOUTER OU MODIFIER UN UTILISATEUR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $uid = $_POST['uid'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $poste = $_POST['poste'];
    $user_id = $_POST['user_id'];

    if (empty($user_id)) { // Mode Ajout
        $stmt = $conn->prepare("INSERT INTO utilisateur (uid, nom, prenom, poste) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $uid, $nom, $prenom, $poste);
    } else { // Mode Modification
        $stmt = $conn->prepare("UPDATE utilisateur SET uid = ?, nom = ?, prenom = ?, poste = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $uid, $nom, $prenom, $poste, $user_id);
    }
    
    if ($stmt->execute()) {
        header("Location: gestion_utilisateurs.php"); // Rediriger pour éviter la resoumission
        exit();
    }
    $stmt->close();
}

// SUPPRIMER UN UTILISATEUR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $user_id = $_POST['user_id'];
    $stmt = $conn->prepare("DELETE FROM utilisateur WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        header("Location: gestion_utilisateurs.php");
        exit();
    }
    $stmt->close();
}

// PRÉ-REMPLIR LE FORMULAIRE POUR LA MODIFICATION
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $user_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT uid, nom, prenom, poste FROM utilisateur WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $uid = $user['uid'];
        $nom = $user['nom'];
        $prenom = $user['prenom'];
        $poste = $user['poste'];
        $edit_mode = true;
    }
    $stmt->close();
}

// --- RÉCUPÉRATION DES UTILISATEURS POUR L'AFFICHAGE ---
$users_result = $conn->query("SELECT id, uid, nom, prenom, poste FROM utilisateur ORDER BY nom, prenom");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Système RFID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
</head>
<body>
    <!-- Navigation -->
    <nav class="top-nav">
        <div class="nav-container">
            <a href="dashboard.php" class="logo">
                <i class="fas fa-id-card"></i>
                <span>RFID System</span>
            </a>
            
            <!-- Menu principal -->
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de Bord</span>
                </a>
                <a href="gestion_utilisateurs.php" class="nav-item active">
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
            
            <!-- Menu utilisateur -->
            <div class="user-menu">
                <div class="user-profile">
                    <div class="user-avatar">AD</div>
                    <div class="user-info">
                        <span class="user-name">Admin</span>
                        <span class="user-role">Administrateur</span>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="dropdown-menu">
                    <a href="profil.php" class="dropdown-item">
                        <i class="fas fa-user"></i> Mon profil
                    </a>
                    <a href="logout.php" class="dropdown-item">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>
            
            <!-- Bouton menu mobile -->
            
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="main-content">
        <!-- En-tête de page -->
        <header class="header">
            <h1>Gestion des Utilisateurs</h1>
        </header>

        <!-- Section formulaire -->
        <section class="form-section">
            <h2><?php echo $edit_mode ? 'Modifier l\'utilisateur' : 'Ajouter un nouvel utilisateur'; ?></h2>
            
            <form method="POST" action="gestion_utilisateurs.php">
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
                
                <div class="form-grid">
                    <input type="text" name="uid" placeholder="UID RFID" value="<?php echo htmlspecialchars($uid); ?>" required>
                    <input type="text" name="prenom" placeholder="Prénom" value="<?php echo htmlspecialchars($prenom); ?>" required>
                    <input type="text" name="nom" placeholder="Nom" value="<?php echo htmlspecialchars($nom); ?>" required>
                    <input type="text" name="poste" placeholder="Poste" value="<?php echo htmlspecialchars($poste); ?>" required>
                </div>
                
                <div class="form-actions">
                    <?php if ($edit_mode): ?>
                        <button type="submit" name="save" class="btn-primary">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                        <a href="gestion_utilisateurs.php" class="btn-secondary">Annuler</a>
                    <?php else: ?>
                        <button type="submit" name="save" class="btn-primary">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- Section liste des utilisateurs -->
        <section class="activity-section">
            <header class="section-header">
                <h2>Liste des Utilisateurs</h2>
            </header>
            
            <div class="table-responsive">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>UID</th>
                            <th>Nom Complet</th>
                            <th>Poste</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users_result && $users_result->num_rows > 0): ?>
                            <?php while($row = $users_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['uid']); ?></td>
                                    <td><?php echo htmlspecialchars($row['prenom']) . " " . htmlspecialchars($row['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($row['poste']); ?></td>
                                    <td class="actions">
                                        <a href="gestion_utilisateurs.php?edit=<?php echo htmlspecialchars($row['id']); ?>" 
                                           class="btn-icon btn-edit" 
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" 
                                              action="gestion_utilisateurs.php" 
                                              style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                            <input type="hidden" name="delete" value="1">
                                            <button type="button" name="delete_button" class="btn-icon btn-delete" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center;padding:2rem;">
                                    Aucun utilisateur trouvé.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('button[name="delete_button"]');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault(); // Empêche la soumission immédiate du formulaire
                    const form = this.closest('form'); // Trouve le formulaire parent

                    Swal.fire({
                        title: 'Êtes-vous sûr ?',
                        text: 'Vous ne pourrez pas revenir en arrière !',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Oui, supprimer !',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // Soumet le formulaire si confirmé
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>