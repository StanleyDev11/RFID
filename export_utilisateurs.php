<?php
include 'db_connect.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=utilisateurs_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

fputcsv($output, array('ID', 'UID', 'Nom', 'Prénom', 'Poste'));

$result = $conn->query("SELECT id, uid, nom, prenom, poste FROM utilisateur ORDER BY id DESC");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
?>