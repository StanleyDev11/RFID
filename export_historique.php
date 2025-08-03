<?php
include 'db_connect.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=historique_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

fputcsv($output, array('ID', 'Utilisateur', 'Date et Heure', 'Statut'));

$query = "
    SELECT p.id, u.nom, u.prenom, p.datetime, p.statut 
    FROM presence p
    JOIN utilisateur u ON p.utilisateur_id = u.id
    ORDER BY p.datetime DESC";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $line = [
            $row['id'],
            $row['prenom'] . ' ' . $row['nom'],
            $row['datetime'],
            $row['statut']
        ];
        fputcsv($output, $line);
    }
}

fclose($output);
?>