<?php
// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$database = "arduino_presence_db";

$conn = new mysqli($host, $user, $password, $database);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer les données du personnel
$personnel_query = "SELECT id, uid, nom, prenom, poste FROM utilisateur";
$personnel_result = $conn->query($personnel_query);

// Récupérer les données de présence
$presence_query = "SELECT p.id, u.nom, u.prenom, p.datetime, p.statut 
                   FROM presence p
                   JOIN utilisateur u ON p.utilisateur_id = u.id
                   ORDER BY p.datetime DESC";
$presence_result = $conn->query($presence_query);

// Compter le nombre total d'entrées
$total_query = "SELECT COUNT(*) as total FROM presence";
$total_result = $conn->query($total_query);
$total_row = $total_result->fetch_assoc();
$total = $total_row['total'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Contrôle d'Accès par Badge</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        .section {
            margin-bottom: 30px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .action-buttons a {
            margin-right: 5px;
            text-decoration: none;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 12px;
        }
        .edit {
            background-color: #4CAF50;
            color: white;
        }
        .copy {
            background-color: #2196F3;
            color: white;
        }
        .delete {
            background-color: #f44336;
            color: white;
        }
        .search-box {
            margin-bottom: 20px;
        }
        .total-box {
            background-color: #e9f7ef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tableau de bord de notre application web</h1>
        <h2>CONTRÔLE D'ACCÈS PAR BADGE</h2>
        
        <div class="section">
            <h3>Tableau de Bord</h3>
            <ul>
                <li><strong>LISTE</strong>
                    <ul>
                        <li>Liste des enregistrements</li>
                        <li>Liste du Personnel</li>
                        <li>Ajout d'un Badge</li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="search-box">
            <h3>Rechercher</h3>
            <input type="text" id="searchInput" placeholder="Rechercher...">
        </div>

        <div class="section">
            <h3>Tableau de bord</h3>
            <div class="total-box">
                <strong>TOTAL</strong><br>
                <?php echo $total; ?>
            </div>

            <h4>Liste du Personnel</h4>
            <table id="personnelTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>UID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Poste</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($personnel_result->num_rows > 0) {
                        while($row = $personnel_result->fetch_assoc()) {
                            echo "<tr>
                                    <td>".$row["id"]."</td>
                                    <td>".$row["uid"]."</td>
                                    <td>".$row["nom"]."</td>
                                    <td>".$row["prenom"]."</td>
                                    <td>".$row["poste"]."</td>
                                    <td class='action-buttons'>
                                        <a href='#' class='edit'>Éditer</a>
                                        <a href='#' class='copy'>Copier</a>
                                        <a href='#' class='delete'>Supprimer</a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Aucun personnel trouvé</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h4 style="margin-top: 30px;">Liste des enregistrements de présence</h4>
            <table id="presenceTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date/Heure</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($presence_result->num_rows > 0) {
                        while($row = $presence_result->fetch_assoc()) {
                            echo "<tr>
                                    <td>".$row["id"]."</td>
                                    <td>".$row["nom"]."</td>
                                    <td>".$row["prenom"]."</td>
                                    <td>".$row["datetime"]."</td>
                                    <td>".$row["statut"]."</td>
                                    <td class='action-buttons'>
                                        <a href='#' class='edit'>Éditer</a>
                                        <a href='#' class='copy'>Copier</a>
                                        <a href='#' class='delete'>Supprimer</a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Aucun enregistrement de présence trouvé</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Fonction de recherche
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tables = ['personnelTable', 'presenceTable'];
            
            tables.forEach(tableId => {
                const table = document.getElementById(tableId);
                const rows = table.getElementsByTagName('tr');
                
                for (let i = 1; i < rows.length; i++) {
                    const row = rows[i];
                    let found = false;
                    const cells = row.getElementsByTagName('td');
                    
                    for (let j = 0; j < cells.length - 1; j++) { // Exclure la colonne Actions
                        const cellText = cells[j].textContent.toLowerCase();
                        if (cellText.includes(searchValue)) {
                            found = true;
                            break;
                        }
                    }
                    
                    row.style.display = found ? '' : 'none';
                }
            });
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>