<?php
include 'config.php';

// Căutăm ID-ul produsului care are "Oferta" în nume
$sql = "SELECT id FROM produse WHERE nume LIKE '%Oferta%' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id = $row['id'];
   
    header("Location: detalii_produs.php?id=$id");
    exit();
} else {
    // Dacă nu găsește nimic, te trimite înapoi la index sau la toate produsele
    header("Location: produse.php");
    exit();
}
?>