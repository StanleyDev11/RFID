<?php
// Inclure la connexion à la base de données
include 'db_connect.php';

// --- CONFIGURATION DE LA PAGINATION ---
$results_per_page = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $results_per_page;

// --- GESTION DES FILTRES ---
$search_user = isset($_GET['search_user']) ? $_GET['search_user'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Construire la requête de base
$where_clauses = [];
$params = [];
$types = '';

if (!empty($search_user)) {
    $where_clauses[] = "(u.nom LIKE ? OR u.prenom LIKE ?)";
    $search_param = "%{$search_user}%";
    $params[] = &$search_param;
    $params[] = &$search_param;
    $types .= 'ss';
}

if (!empty($start_date)) {
    $where_clauses[] = "DATE(p.datetime) >= ?";
    $params[] = &$start_date;
    $types .= 's';
}

if (!empty($end_date)) {
    $where_clauses[] = "DATE(p.datetime) <= ?";
    $params[] = &$end_date;
    $types .= 's';
}

$where_sql = count($where_clauses) > 0 ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

// --- COMPTER LE NOMBRE TOTAL DE RÉSULTATS ---
$count_query = "SELECT COUNT(*) as total FROM presence p JOIN utilisateur u ON p.utilisateur_id = u.id $where_sql";
$stmt_count = $conn->prepare($count_query);
if (count($params) > 0) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_results = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_results / $results_per_page);

// --- RÉCUPÉRER LES RÉSULTATS POUR LA PAGE ACTUELLE ---
$presence_query = "
    SELECT u.nom, u.prenom, p.datetime, p.statut 
    FROM presence p
    JOIN utilisateur u ON p.utilisateur_id = u.id
    $where_sql
    ORDER BY p.datetime DESC
    LIMIT ? OFFSET ?";

$stmt = $conn->prepare($presence_query);
$limit_params = $params;
$limit_params[] = &$results_per_page;
$limit_params[] = &$offset;
$limit_types = $types . 'ii';

if (count($limit_params) > 0) {
    $stmt->bind_param($limit_types, ...$limit_params);
}

$stmt->execute();
$presence_result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de Présence - Système RFID</title>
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
            <a href="dashboard.php" class="nav-item">
                <i class="fas fa-tachometer-alt"></i>
                <span>Tableau de Bord</span>
            </a>
            <a href="gestion_utilisateurs.php" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Utilisateurs</span>
            </a>
            <a href="historique.php" class="nav-item active">
                <i class="fas fa-history"></i>
                <span>Historique</span>
            </a>
            <a href="parametres.php" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </div>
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
        
    </div>
</nav>

    <main class="main-content">
            <div class="header">
                <h1 class="page-title">Historique des Présences</h1>
            </div>

            <div class="filter-section form-section">
                <form method="GET" action="historique.php">
                    <div class="form-grid">
                        <input type="text" name="search_user" placeholder="Rechercher par nom..." value="<?php echo htmlspecialchars($search_user); ?>">
                        <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                        <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                        <button type="submit" class="btn-primary">Filtrer</button>
                    </div>
                </form>
            </div>
            
            <!-- Presence List -->
            <div class="activity-section">
                <div class="section-header">
                    <h2>Résultats</h2>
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
    if ($presence_result && $presence_result->num_rows > 0) {
        while($row = $presence_result->fetch_assoc()) {
            // Déterminer la classe CSS en fonction du statut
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
                <i class='fas fa-info-circle'></i> Aucun résultat trouvé pour les filtres actuels.
            </td>
        </tr>";
    }
    ?>
</tbody>
                    </table>
                </div>

                <div class="pagination">
                    <?php if ($total_pages > 1): ?>
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>&search_user=<?php echo urlencode($search_user); ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="pagination-link">Précédent</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search_user=<?php echo urlencode($search_user); ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="pagination-link <?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>&search_user=<?php echo urlencode($search_user); ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="pagination-link">Suivant</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
</body>
</html>