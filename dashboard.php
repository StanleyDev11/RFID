<?php
session_start();

// Rediriger si l'utilisateur n'est pas connecté
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}

// Inclure la connexion à la base de données
include 'db_connect.php';

$username = $_SESSION['username'] ?? 'Invité';
$user_role = $_SESSION['role'] ?? 'Utilisateur';

// Initialiser les variables
$total_users = 0;
$entries_today = 0;
$exits_today = 0;
$recent_activity_result = null;

// Récupérer les données statistiques
try {
    // Nombre total d'utilisateurs
    $total_users_query = $conn->query("SELECT COUNT(*) as total FROM utilisateur");
    if ($total_users_query && $total_users_query->num_rows > 0) {
        $total_users = $total_users_query->fetch_assoc()['total'];
    }

    // Entrées aujourd'hui
    $today = date("Y-m-d");
    $entries_query = $conn->query("SELECT COUNT(*) as entries FROM presence WHERE statut = 'Entrer' AND DATE(datetime) = '$today'");
    if ($entries_query && $entries_query->num_rows > 0) {
        $entries_today = $entries_query->fetch_assoc()['entries'];
    }

    // Sorties aujourd'hui
    $exits_query = $conn->query("SELECT COUNT(*) as exits FROM presence WHERE statut = 'Sortie' AND DATE(datetime) = '$today'");
    if ($exits_query && $exits_query->num_rows > 0) {
        $exits_today = $exits_query->fetch_assoc()['exits'];
    }

    // Activité récente
    $recent_activity_query = "
        SELECT u.nom, u.prenom, p.datetime, p.statut 
        FROM presence p
        JOIN utilisateur u ON p.utilisateur_id = u.id
        ORDER BY p.datetime DESC
        LIMIT 8";
    $recent_activity_result = $conn->query($recent_activity_query);

} catch (Exception $e) {
    error_log("Erreur dans dashboard.php: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Système RFID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-container">
            <a href="dashboard.php" class="logo">
                <i class="fas fa-id-card"></i>
                <span>RFID System</span>
            </a>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item active">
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
                        <a href="profil.php" class="dropdown-item">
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

    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Tableau de Bord</h1>
            <div class="actions">
                
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card users">
                <div class="stat-title">Utilisateurs Totaux</div>
                <div class="stat-value"><?php echo htmlspecialchars($total_users); ?></div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>5% vs hier</span>
                </div>
            </div>
            
            <div class="stat-card entries">
                <div class="stat-title">Entrées Aujourd'hui</div>
                <div class="stat-value"><?php echo htmlspecialchars($entries_today); ?></div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>12% vs hier</span>
                </div>
            </div>
            
            <div class="stat-card exits">
                <div class="stat-title">Sorties Aujourd'hui</div>
                <div class="stat-value"><?php echo htmlspecialchars($exits_today); ?></div>
                <div class="stat-change negative">
                    <i class="fas fa-arrow-down"></i>
                    <span>3% vs hier</span>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="activity-section">
            <div class="section-header">
                <h2 class="section-title">Activité Récente</h2>
                
            </div>
            
            <div class="table-responsive">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Heure</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($recent_activity_result && $recent_activity_result->num_rows > 0) {
                            while($row = $recent_activity_result->fetch_assoc()) {
                                $status_class = strtolower($row['statut']) === 'entrer' ? 'entry' : 'exit';
                                $status_icon = strtolower($row['statut']) === 'entrer' ? 'fas fa-sign-in-alt' : 'fas fa-sign-out-alt';
                                
                                echo "<tr>";
                                echo "<td>
                                    <div class='user-info-sm'>
                                        <div class='user-avatar-sm'>".htmlspecialchars(substr($row['prenom'], 0, 1)).htmlspecialchars(substr($row['nom'], 0, 1))."</div>
                                        <div>".htmlspecialchars($row['prenom'])." ".htmlspecialchars($row['nom'])."</div>
                                    </div>
                                </td>";
                                echo "<td>
                                    <div class='time-info'>
                                        <span>".htmlspecialchars(date("H:i", strtotime($row['datetime'])))."</span>
                                        <span class='date'>".htmlspecialchars(date("d/m/Y", strtotime($row['datetime'])))."</span>
                                    </div>
                                </td>";
                                echo "<td>
                                    <span class='status-badge $status_class'>
                                        <i class='$status_icon'></i>
                                        ".htmlspecialchars($row['statut'])."
                                    </span>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='3' style='text-align: center; padding: 2rem; color: var(--gray-text);'>
                                    <i class='fas fa-info-circle'></i> Aucune activité récente
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Script pour le menu déroulant
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion du menu utilisateur
            const userMenu = document.querySelector('.user-menu');
            if (userMenu) {
                userMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.querySelector('.dropdown-menu').classList.toggle('show');
                });
            }

            // Fermer le menu déroulant quand on clique ailleurs
            document.addEventListener('click', function() {
                const dropdowns = document.querySelectorAll('.dropdown-menu');
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            });

            // Bouton d'actualisation
            const refreshBtn = document.querySelector('.btn-refresh');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    this.classList.add('refreshing');
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                });
            }
        });
    </script>
    <script>
        const refreshInterval = localStorage.getItem('refreshInterval') || '2';
        if (refreshInterval > 0) {
            setInterval(function() {
                window.location.reload();
            }, refreshInterval * 1000);
        }
    </script>
</body>
</html>