<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$mesaj = "";
$tip_mesaj = "";

// Preluăm datele actuale
$query = $conn->prepare("SELECT nume, parola FROM utilizatori WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$user_data = $query->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nume_nou = trim($_POST['nume']);
    $parola_actuala = $_POST['parola_actuala'];
    $parola_noua = $_POST['parola_noua'];
    $parola_confirma = $_POST['parola_confirma'];
    
    $eroare = false;

    // SCENARIUL 1: Schimbare doar NUME (fără câmpuri de parolă completate)
    if (!empty($nume_nou) && empty($parola_noua)) {
        if ($nume_nou !== $user_data['nume']) {
            $upd = $conn->prepare("UPDATE utilizatori SET nume = ? WHERE id = ?");
            $upd->bind_param("si", $nume_nou, $user_id);
            if ($upd->execute()) {
                $_SESSION['user_nume'] = $nume_nou;
                $mesaj = "Numele a fost actualizat cu succes!";
                $tip_mesaj = "success";
            }
        } else {
            $mesaj = "Numele este același cu cel actual.";
            $tip_mesaj = "error";
        }
    } 
    
    // SCENARIUL 2 & 3: Schimbare PAROLĂ (sau Nume + Parolă)
    else if (!empty($parola_noua)) {
        // Verificăm parola actuală obligatoriu pentru securitate
        if (!password_verify($parola_actuala, $user_data['parola'])) {
            $mesaj = "Parola actuală este incorectă!";
            $tip_mesaj = "error";
            $eroare = true;
        } 
        // Verificăm dacă parolele noi coincid
        else if ($parola_noua !== $parola_confirma) {
            $mesaj = "Parolele noi nu coincid!";
            $tip_mesaj = "error";
            $eroare = true;
        } 
        // Verificăm lungimea
        else if (strlen($parola_noua) < 6) {
            $mesaj = "Parola nouă trebuie să aibă minim 6 caractere!";
            $tip_mesaj = "error";
            $eroare = true;
        }

        if (!$eroare) {
            // Actualizăm tot (Nume și Parolă)
            $hash_nou = password_hash($parola_noua, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE utilizatori SET nume = ?, parola = ? WHERE id = ?");
            $upd->bind_param("ssi", $nume_nou, $hash_nou, $user_id);
            
            if ($upd->execute()) {
                $_SESSION['user_nume'] = $nume_nou;
                $mesaj = "Toate modificările au fost salvate!";
                $tip_mesaj = "success";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setări Cont - Prima Market</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .settings-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { color: #2d5a27; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: #2d5a27; color: white; border: none; padding: 15px; width: 100%; border-radius: 30px; cursor: pointer; font-weight: bold; margin-top: 10px; transition: 0.3s; }
        .btn-save:hover { background: #76bc21; }
        .alert { padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-size: 14px; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-success { background: #d4edda; color: #155724; }
        .hint { font-size: 11px; color: #888; margin-top: 2px; }
    </style>
</head>
<body>

<div class="settings-card">
    <h2>⚙️ Setări Profil</h2>

    <?php if ($mesaj): ?>
        <div class="alert alert-<?php echo $tip_mesaj; ?>"><?php echo $mesaj; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nume Utilizator</label>
            <input type="text" name="nume" value="<?php echo htmlspecialchars($user_data['nume']); ?>" required>
        </div>

        <div style="background: #f9f9f9; padding: 15px; border-radius: 10px; border: 1px solid #eee;">
            <p style="margin: 0 0 10px 0; font-size: 13px; font-weight: bold; color: #555;">🔒 Schimbare Parolă (Opțional)</p>
            
            <div class="form-group">
                <label>Parola Actuală</label>
                <input type="password" name="parola_actuala" placeholder="Necesară doar pentru parolă nouă">
            </div>

            <div class="form-group">
                <label>Parola Nouă</label>
                <input type="password" name="parola_noua" placeholder="Minim 6 caractere">
            </div>

            <div class="form-group">
                <label>Confirmă Parola Nouă</label>
                <input type="password" name="parola_confirma" placeholder="Repetă parola">
            </div>
        </div>

        <button type="submit" class="btn-save">Salvează Modificările</button>
        <a href="index.php" style="display:block; text-align:center; margin-top:15px; text-decoration:none; color:#666; font-size:13px;">← Înapoi la magazin</a>
    </form>
</div>

</body>
</html>