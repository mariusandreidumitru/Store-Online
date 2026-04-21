<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$comenzi = $conn->query("SELECT * FROM comenzi WHERE id_utilizator = $user_id ORDER BY data_comanda DESC");
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Comenzile Mele - Prima Market</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f4; padding: 20px; }
        .container { max-width: 800px; margin: auto; }
        .comanda-card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .status { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-procesare { background: #fff3cd; color: #856404; }
        .status-expediat { background: #d4edda; color: #155724; }
        .awb-box { margin-top: 10px; padding: 10px; background: #e7f1ff; border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Istoric Comenzi</h1>
        <a href="index.php">← Înapoi la magazin</a>
        <br><br>

        <?php if($comenzi->num_rows > 0): ?>
            <?php while($c = $comenzi->fetch_assoc()): ?>
                <div class="comanda-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <strong>Comandă #<?php echo $c['id']; ?></strong>
                        <span class="status <?php echo ($c['status'] == 'Expediat') ? 'status-expediat' : 'status-procesare'; ?>">
                            <?php echo strtoupper($c['status']); ?>
                        </span>
                    </div>
                    <p>Data: <?php echo date('d.m.Y', strtotime($c['data_comanda'])); ?></p>
                    <p>Total: <strong><?php echo $c['total']; ?> LEI</strong></p>

                    <?php if($c['awb']): ?>
                        <div class="awb-box">
                            <strong>🚚 Status Livrare:</strong> Coletul tău a fost predat curierului.<br>
                            <strong>Cod Tracking (AWB):</strong> <?php echo $c['awb']; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nu ai plasat nicio comandă încă.</p>
        <?php endif; ?>
    </div>
</body>
</html>