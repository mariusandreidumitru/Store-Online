<?php
// Pornim sesiunea pentru a avea acces la ea
session_start();

// Ștergem toate variabilele din sesiune
$_SESSION = array();

// Distrugem sesiunea complet
session_destroy();

// Redirecționăm utilizatorul către pagina principală
header("Location: index.php");
exit();
?>