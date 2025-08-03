<?php
// Inclure la connexion à la base de données
include 'db_connect.php';

$message = '';

// Traitement de la purge de l'historique
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purge_action'])) {
    $interval = '';
    switch ($_POST['purge_action']) {
        case '3_months':
            $interval = '3 MONTH';
            break;
        case '6_months':
            $interval = '6 MONTH';
            break;
        case '1_year':
            $interval = '1 YEAR';
            break;
        case 'all':
            $interval = 'all';
            break;
    }

    if ($interval) {
        if ($interval === 'all') {
            $sql = "DELETE FROM presence";
            $stmt = $conn->prepare($sql);
        } else {
            $sql = "DELETE FROM presence WHERE datetime < DATE_SUB(NOW(), INTERVAL $interval)";
            $stmt = $conn->prepare($sql);
        }
        
        if ($stmt && $stmt->execute()) {
            $count = $stmt->affected_rows;
            $message = "<div class='alert alert-success'>Opération réussie ! " . htmlspecialchars($count) . " enregistrements ont été supprimés.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur lors de la suppression des enregistrements.</div>";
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
    <title>Paramètres - Système RFID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <a href="parametres.php" class="nav-item active">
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
            <div class="page-header">
                <h1 class="page-title">Paramètres</h1>
            </div>

            <?php if (!empty($message)): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const messageDiv = document.createElement('div');
                    messageDiv.innerHTML = <?php echo json_encode($message); ?>;
                    const isSuccess = messageDiv.querySelector('.alert-success');
                    const isError = messageDiv.querySelector('.alert-danger');

                    if (isSuccess) {
                        Swal.fire(
                            'Succès !',
                            isSuccess.textContent.trim(),
                            'success'
                        );
                    } else if (isError) {
                        Swal.fire(
                            'Erreur !',
                            isError.textContent.trim(),
                            'error'
                        );
                    }
                });
            </script>
            <?php endif; ?>

            <div class="settings-section form-section">
                <h2>Maintenance de la base de données</h2>
                <p>Supprimez les anciens enregistrements de présence pour optimiser les performances.</p>
                
                <div class="purge-container">
                    <div class="purge-card">
                        <h3>Purger l'historique</h3>
                        <p>Cette action est irréversible. Soyez prudent.</p>
                        <form method="POST" action="parametres.php" class="purge-form">
                            <input type="hidden" name="purge_action" id="purge_action_input" value="">
                            <div class="purge-actions">
                                <button type="button" class="btn-danger btn-purge" data-action="3_months">Plus de 3 mois</button>
                                <button type="button" class="btn-danger btn-purge" data-action="6_months">Plus de 6 mois</button>
                                <button type="button" class="btn-danger btn-purge" data-action="1_year">Plus de 1 an</button>
                                <button type="button" class="btn-danger-outline btn-purge" data-action="all">Tout supprimer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="settings-section form-section">
                <h2>Exportation et Sauvegarde</h2>
                <p>Téléchargez les données des utilisateurs ou l'historique des présences au format CSV.</p>
                <div class="export-actions">
                    <a href="export_utilisateurs.php" class="btn-secondary">
                        <i class="fas fa-users"></i> Exporter les Utilisateurs
                    </a>
                    <a href="export_historique.php" class="btn-secondary">
                        <i class="fas fa-history"></i> Exporter l'Historique
                    </a>
                </div>
            </div>

            

            <div class="settings-section form-section">
                <h2>Paramètres du Tableau de Bord</h2>
                <div class="form-grid">
                    <div>
                        <label for="refresh-interval">Intervalle d'actualisation (secondes)</label>
                        <select id="refresh-interval">
                            <option value="2">2</option>
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="30">30</option>
                            <option value="0">Jamais</option>
                        </select>
                    </div>
                </div>
            </div>
        </main>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const purgeButtons = document.querySelectorAll('.btn-purge');
        const purgeForm = document.querySelector('.purge-form');
        const purgeActionInput = document.getElementById('purge_action_input');

        purgeButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const action = this.dataset.action;
                const actionText = this.textContent.trim();

                Swal.fire({
                    title: 'Êtes-vous sûr ?',
                    text: `Vous êtes sur le point de supprimer les enregistrements de plus de ${actionText}. Cette action est irréversible !`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'var(--danger-color)',
                    cancelButtonColor: 'var(--gray-text)',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        purgeActionInput.value = action;
                        purgeForm.submit();
                    }
                });
            });
        });

        const refreshIntervalSelect = document.getElementById('refresh-interval');
        if (refreshIntervalSelect) {
            // Set initial value from localStorage
            const savedInterval = localStorage.getItem('refreshInterval');
            if (savedInterval) {
                refreshIntervalSelect.value = savedInterval;
            }

            // Save value to localStorage on change
            refreshIntervalSelect.addEventListener('change', function() {
                localStorage.setItem('refreshInterval', this.value);
            });
        }
    });
    </script>
</body>
</html>