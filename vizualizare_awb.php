<?php
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT * FROM comenzi WHERE id = $id");
$c = $res->fetch_assoc();

if (!$c || !$c['awb']) {
    die("AWB-ul nu a fost generat pentru această comandă.");
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <title>AWB - <?php echo $c['awb']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; display: flex; justify-content: center; padding: 50px; }
        .awb-label { width: 400px; border: 3px solid black; padding: 20px; position: relative; }
        .header { border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; }
        .barcode { background: black; color: white; height: 60px; display: flex; align-items: center; justify-content: center; letter-spacing: 10px; font-weight: bold; margin: 20px 0; }
        .section { margin-bottom: 15px; font-size: 14px; }
        .label-title { font-weight: bold; text-decoration: underline; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <div class="awb-label">
        <div class="header">
            <strong>PRIMA MARKET LOGISTICS</strong>
            <span>EXPEDIȚIE STANDARD</span>
        </div>
        
        <div class="section">
            <span class="label-title">EXPEDITOR:</span><br>
            PRIMA MARKET SRL<br>
            Strada Principală, Călinești, Argeș
        </div>

        <div class="section">
            <span class="label-title">DESTINATAR:</span><br>
            <strong><?php echo $c['nume_client']; ?></strong><br>
            <?php echo $c['adresa']; ?><br>
            Tel: <?php echo $c['telefon']; ?>
        </div>

        <div class="barcode">
            <?php echo $c['awb']; ?>
        </div>

        <div class="section" style="text-align: center;">
            <small>Data: <?php echo date('d-m-Y', strtotime($c['data_comanda'])); ?></small><br>
            <strong>COD BARE: <?php echo $c['awb']; ?></strong>
        </div>

        <button class="print-btn" onclick="window.print()" style="margin-top:20px; width:100%; padding:10px; cursor:pointer;">Printează Etichetă</button>
    </div>
</body>
</html>