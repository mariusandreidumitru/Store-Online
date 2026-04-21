<?php
session_start();
include 'config.php';

if(isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $parola = $_POST['parola'];

    $result = $conn->query("SELECT * FROM utilizatori WHERE email = '$email'");
    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if(password_verify($parola, $user['parola'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nume'] = $user['nume'];
            header("Location: index.php");
        } else { $eroare = "Parolă incorectă!"; }
    } else { $eroare = "Utilizatorul nu există!"; }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <title>Login - Prima Market</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { color: #2d5a27; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { width: 100%; background: #2d5a27; color: white; border: none; padding: 12px; border-radius: 25px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #76bc21; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Autentificare</h2>
        <?php if(isset($eroare)) echo "<p style='color:red'>$eroare</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="parola" placeholder="Parolă" required>
            <button type="submit" name="login" class="btn">Intră în cont</button>
        </form>
        <p style="text-align:center">Nu ai cont? <a href="register.php" style="color:#2d5a27">Înregistrează-te</a></p>
    </div>
</body>
</html>