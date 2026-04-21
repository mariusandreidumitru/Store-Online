<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "prima_market";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexiune eșuată: " . $conn->connect_error);
}
?>