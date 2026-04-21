<?php
include 'config.php';

// 1. Actualizare Status
if(isset($_POST['update_status'])) {
    $id_comanda = $_POST['id_comanda'];
    $nou_status = $_POST['status'];
    $conn->query("UPDATE comenzi SET status = '$nou_status' WHERE id = $id_comanda");
    
    // REDIRECȚIONARE: Previne re-executarea la refresh
    header("Location: admin_comenzi.php");
    exit();
}

// 2. Logica Generare AWB (Îmbunătățită)
if(isset($_POST['genereaza_awb'])) {
    $id_comanda = $_POST['id_comanda'];

    // PASUL 1: Verificăm DACĂ EXISTĂ deja un AWB pentru această comandă
    $verif = $conn->query("SELECT awb FROM comenzi WHERE id = $id_comanda");
    $comanda_actuala = $verif->fetch_assoc();

    // PASUL 2: Generăm doar dacă coloana awb este goală
    if (empty($comanda_actuala['awb'])) {
        $numar_awb = "PRIMA-RO-" . rand(10000000, 99999999);
        $conn->query("UPDATE comenzi SET awb = '$numar_awb' WHERE id = $id_comanda");
    }

    // PASUL 3: REDIRECȚIONARE - Aceasta rezolvă fereastra de "Confirm form resubmission"
    header("Location: admin_comenzi.php");
    exit();
}

$comenzi = $conn->query("SELECT * FROM comenzi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestionare Comenzi</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background-color: #f8f9fa; }
        h1 { color: #2d5a27; border-bottom: 2px solid #76bc21; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2d5a27; color: white; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #f1f1f1; }
        
        .status-badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; background: #eee; border: 1px solid #ccc; }
        .awb-label { display: block; margin-top: 5px; color: #0056b3; font-weight: bold; font-size: 12px; background: #e7f1ff; padding: 8px; border-radius: 4px; border: 1px dashed #007bff; }
        .produse-lista { font-size: 12px; color: #555; background: #fdfdfd; padding: 8px; border-radius: 4px; border: 1px solid #eee; margin-top: 5px; }
        
        .btn-save { background: #76bc21; color: white; border: none; padding: 7px 12px; cursor: pointer; border-radius: 4px; font-weight: bold; }
        .btn-awb { background: #007bff; color: white; border: none; padding: 8px 12px; cursor: pointer; border-radius: 4px; font-weight: bold; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>Panou Control Comenzi - Prima Market</h1>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Client & Produse</th>
            <th>Contact & Adresă</th>
            <th>Total</th>
            <th>Status & Tracking</th>
            <th>Acțiuni</th>
        </tr>
        <?php while($c = $comenzi->fetch_assoc()): ?>
        <tr>
            <td><strong>#<?php echo $c['id']; ?></strong></td>
            
            <td>
                <strong><?php echo $c['nume_client']; ?></strong><br>
                <div class="produse-lista">
                    <?php 
                    $id_c = $c['id'];
                    $detalii = $conn->query("SELECT * FROM detalii_comenzi WHERE id_comanda = $id_c");
                    while($d = $detalii->fetch_assoc()) {
                        echo "• " . $d['nume_produs'] . " (x" . $d['cantitate'] . ")<br>";
                    }
                    ?>
                </div>
            </td>
            
            <td>
                📞 <?php echo $c['telefon']; ?><br>
                📍 <small><?php echo $c['adresa']; ?></small>
            </td>
            
            <td><strong><?php echo number_format($c['total'], 2); ?> LEI</strong></td>
            
            <td>
                <span class="status-badge">
                    <?php echo strtoupper($c['status']); ?>
                </span>

                <?php if($c['status'] == 'Expediat'): ?>
                    <?php if(empty($c['awb'])): ?>
                        <form method="POST">
                            <input type="hidden" name="id_comanda" value="<?php echo $c['id']; ?>">
                            <button type="submit" name="genereaza_awb" class="btn-awb">📦 Generează AWB</button>
                        </form>
                    <?php else: ?>
                        <div class="awb-label">
                            🚚 <?php echo $c['awb']; ?> <br>
                            <a href="vizualizare_awb.php?id=<?php echo $c['id']; ?>" target="_blank" style="color: #007bff; text-decoration: none; font-size: 11px;">📄 Vezi Etichetă</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
            
            <td>
                <form method="POST">
                    <input type="hidden" name="id_comanda" value="<?php echo $c['id']; ?>">
                    <select name="status" class="status-select">
                        <option value="In procesare" <?php if($c['status'] == 'In procesare') echo 'selected'; ?>>În procesare</option>
                        <option value="Expediat" <?php if($c['status'] == 'Expediat') echo 'selected'; ?>>Expediat</option>
                        <option value="Anulat" <?php if($c['status'] == 'Anulat') echo 'selected'; ?>>Anulat</option>
                    </select>
                    <button type="submit" name="update_status" class="btn-save">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>