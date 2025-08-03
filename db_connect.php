<?php
$host = "localhost";
$user = "root";
$password = ""; // Mettez votre mot de passe MySQL ici si besoin
$database = "arduino_presence_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>