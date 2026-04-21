<?php
session_start();
include 'config.php';

$mesaj = "";

if (isset($_POST['register'])) {
    $nume = $conn->real_escape_string($_POST['nume']);
    $email = $conn->real_escape_string($_POST['email']);
    $parola = $_POST['parola'];
    $confirm_parola = $_POST['confirm_parola'];

    // 1. Verificăm dacă parolele coincid
    if ($parola !== $confirm_parola) {
        $mesaj = "<p style='color:red'>Parolele nu coincid!</p>";
    } else {
        // 2. Verificăm dacă email-ul există deja
        $verificare = $conn->query("SELECT id FROM utilizatori WHERE email = '$email'");
        if ($verificare->num_rows > 0) {
            $mesaj = "<p style='color:red'>Acest email este deja înregistrat!</p>";
        } else {
            // 3. Criptăm parola înainte de salvare
            $parola_criptata = password_hash($parola, PASSWORD_DEFAULT);

            $sql = "INSERT INTO utilizatori (nume, email, parola) VALUES ('$nume', '$email', '$parola_criptata')";

            if ($conn->query($sql) === TRUE) {
                $mesaj = "<p style='color:green'>Cont creat cu succes! <a href='login.php'>Te poți loga aici.</a></p>";
            } else {
                $mesaj = "<p style='color:red'>Eroare: " . $conn->error . "</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <title>Creare Cont - Prima Market</title>
    <style>
        :root { --p-dark: #2d5a27; --p-light: #76bc21; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .register-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 380px; }
        h2 { color: var(--p-dark); text-align: center; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .btn { width: 100%; background: var(--p-dark); color: white; border: none; padding: 14px; border-radius: 30px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; margin-top: 15px; }
        .btn:hover { background: var(--p-light); }
        .back-link { text-align: center; margin-top: 20px; font-size: 14px; }
        a { color: var(--p-dark); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Creare Cont Nou</h2>
        <?php echo $mesaj; ?>
        <form method="POST">
            <input type="text" name="nume" placeholder="Nume Complet" required>
            <input type="email" name="email" placeholder="Adresa de Email" required>
            <input type="password" name="parola" placeholder="Parolă" required>
            <input type="password" name="confirm_parola" placeholder="Confirmă Parola" required>
            <button type="submit" name="register" class="btn">Înregistrare</button>
        </form>
        <div class="back-link">
            Ai deja cont? <a href="login.php">Autentifică-te</a><br><br>
            <a href="index.php" style="font-weight: normal; color: #888;">← Înapoi la magazin</a>
        </div>
    </div>
</body>
</html>