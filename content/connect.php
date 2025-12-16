<?php
$servername = "localhost";
$username = "ffy28_coti";
$password = "pAgj)6nk%H";
$dbname = "ffy28_cotizacionffyj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
