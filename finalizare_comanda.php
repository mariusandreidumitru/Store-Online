<?php
session_start();
include 'config.php';

// Verificăm dacă utilizatorul este logat
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mesaj_eroare = "";
$mesaj_succes = "";

if (isset($_POST['plaseaza_comanda'])) {
    $id_user = $_SESSION['user_id'];
    $nume = trim($conn->real_escape_string($_POST['nume']));
    $adresa = trim($conn->real_escape_string($_POST['adresa']));
    $telefon = trim($conn->real_escape_string($_POST['telefon']));
    $total = $_POST['total_ascuns'];
    $metoda_plata = $_POST['metoda_plata'];
    
    $produse_json = $_POST['produse_json'];
    $produse = json_decode($produse_json, true);

    // --- VALIDARE SERVER-SIDE ---
    $nume_parts = explode(' ', $nume);
    $telefon_valid = preg_match('/^(07|02|03)[0-9]{8}$/', $telefon);

    if (count($nume_parts) < 2) {
        $mesaj_eroare = "Te rugăm să introduci numele complet (Nume și Prenume).";
    } elseif (!$telefon_valid) {
        $mesaj_eroare = "Numărul de telefon nu este valid pentru România (ex: 0722123456).";
    } elseif (strlen($adresa) < 15) {
        $mesaj_eroare = "Adresa este prea scurtă. Te rugăm să introduci o adresă reală și detaliată.";
    } elseif (empty($produse)) {
        $mesaj_eroare = "Coșul tău este gol!";
    } else {
        // --- SALVARE ÎN BAZA DE DATE ---
        $sql = "INSERT INTO comenzi (id_utilizator, nume_client, adresa, telefon, total, metoda_plata) 
                VALUES ('$id_user', '$nume', '$adresa', '$telefon', '$total', '$metoda_plata')";
        
        if ($conn->query($sql) === TRUE) {
            $id_comanda_noua = $conn->insert_id;

            foreach ($produse as $item) {
                $nume_p = $conn->real_escape_string($item['nume']);
                $pret_p = $item['pret'];
                $cant_p = $item['cantitate'];

                $conn->query("INSERT INTO detalii_comenzi (id_comanda, nume_produs, pret_la_momentul_achizitiei, cantitate) 
                              VALUES ('$id_comanda_noua', '$nume_p', '$pret_p', '$cant_p')");
            }
            $mesaj_succes = "Comanda a fost plasată cu succes!";
        } else {
            $mesaj_eroare = "Eroare la salvarea comenzii: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizare Comandă - Prima Market</title>
    <style>
        :root { --p-dark: #2d5a27; --p-light: #76bc21; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f0; margin: 0; padding: 20px; color: #333; }
        .checkout-container { max-width: 700px; margin: 20px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        h2, h3 { color: var(--p-dark); margin-top: 0; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input, textarea, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 15px; }
        input:focus { border-color: var(--p-light); outline: none; box-shadow: 0 0 5px rgba(118, 188, 33, 0.3); }

        .recap-box { background: #f9f9f9; padding: 15px; border-radius: 10px; border: 1px solid #eee; margin-bottom: 20px; }
        .product-line { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .total-line { border-top: 2px solid #ddd; padding-top: 10px; font-weight: bold; font-size: 18px; color: var(--p-dark); }

        .payment-section { background: #fffcf0; padding: 15px; border-radius: 10px; border: 1px solid #ffeeba; margin-bottom: 20px; }
        .card-info { display: none; margin-top: 15px; padding: 15px; background: #fff; border: 1px solid #ddd; border-radius: 8px; }
        
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        .btn-final { background: var(--p-dark); color: white; border: none; padding: 16px; width: 100%; border-radius: 30px; cursor: pointer; font-weight: bold; font-size: 18px; transition: 0.3s; }
        .btn-final:hover { background: var(--p-light); transform: translateY(-2px); }
        .btn-final:disabled { background: #ccc; cursor: not-allowed; transform: none; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>🚚 Finalizare Comandă</h2>

    <?php if ($mesaj_eroare): ?>
        <div class="alert alert-error"><?php echo $mesaj_eroare; ?></div>
    <?php endif; ?>

    <?php if ($mesaj_succes): ?>
        <div class="alert alert-success">
            <div style="font-size: 40px;">✅</div>
            <?php echo $mesaj_succes; ?>
            <p style="font-weight: normal;">Vei fi redirecționat în 4 secunde...</p>
        </div>
        <script>
            localStorage.removeItem('cos_cumparaturi');
            setTimeout(() => { window.location.href = 'index.php'; }, 4000);
        </script>
    <?php else: ?>

    <form method="POST" id="formComanda">
        <h3>1. Informații de Livrare</h3>
        <div class="form-group">
            <label>Nume și Prenume Complet</label>
            <input type="text" name="nume" id="nume" placeholder="ex: Ion Popescu" required minlength="5" pattern="^[A-Za-zȘșȚțĂăÂâÎî\s-]+$">
        </div>
        
        <div class="form-group">
            <label>Număr Telefon (România)</label>
            <input type="tel" name="telefon" id="telefon" placeholder="ex: 07xxxxxxxx" required pattern="^(07|02|03)[0-9]{8}$">
        </div>

        <div class="form-group">
            <label>Adresa Completă</label>
            <textarea name="adresa" id="adresa" rows="3" placeholder="Strada, Nr, Bloc, Scara, Ap, Localitate, Județ" required minlength="15"></textarea>
        </div>

        <h3>2. Produse comandate</h3>
        <div id="recapitulare" class="recap-box"></div>

        <h3>3. Modalitate de Plată</h3>
        <div class="payment-section">
            <div style="display: flex; gap: 20px;">
                <label style="cursor:pointer;"><input type="radio" name="metoda_plata" value="Ramburs" checked onclick="toggleCard(false)"> 💵 Ramburs la livrare</label>
                <label style="cursor:pointer;"><input type="radio" name="metoda_plata" value="Card" onclick="toggleCard(true)"> 💳 Card Online</label>
            </div>

            <div id="cardSection" class="card-info">
                <input type="text" id="card_nr" placeholder="Număr Card (16 cifre)" maxlength="16">
                <div style="display:flex; gap:10px; margin-top:10px;">
                    <input type="text" id="card_exp" placeholder="MM/YY" maxlength="5">
                    <input type="text" id="card_cvv" placeholder="CVV" maxlength="3">
                </div>
                <p style="font-size: 11px; color: #888; margin-top: 10px;">* Aceasta este o simulare de plată securizată.</p>
            </div>
        </div>

        <input type="hidden" name="total_ascuns" id="total_ascuns">
        <input type="hidden" name="produse_json" id="produse_json">
        
        <button type="submit" name="plaseaza_comanda" class="btn-final" id="submitBtn">CONFIRMĂ COMANDA</button>
    </form>
    <?php endif; ?>
</div>

<script>
    // 1. Populare date din LocalStorage
    let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
    let total = 0;
    let html = "";

    cos.forEach(item => {
        let subtotal = item.pret * item.cantitate;
        total += subtotal;
        html += `<div class="product-line">
                    <span>${item.nume} (x${item.cantitate})</span>
                    <span>${subtotal.toFixed(2)} LEI</span>
                 </div>`;
    });

    document.getElementById('recapitulare').innerHTML = html + 
        `<div class="total-line"><span>TOTAL</span><span>${total.toFixed(2)} LEI</span></div>`;
    
    document.getElementById('total_ascuns').value = total.toFixed(2);
    document.getElementById('produse_json').value = JSON.stringify(cos);

    // 2. Logica pentru Card și Validare Buton
    function toggleCard(show) {
        document.getElementById('cardSection').style.display = show ? 'block' : 'none';
        validateForm();
    }

    function validateForm() {
        const isCard = document.querySelector('input[name="metoda_plata"]:checked').value === 'Card';
        const btn = document.getElementById('submitBtn');
        
        if (isCard) {
            const nr = document.getElementById('card_nr').value;
            const exp = document.getElementById('card_exp').value;
            const cvv = document.getElementById('card_cvv').value;
            // Activează butonul doar dacă datele de card sunt completate
            btn.disabled = !(nr.length === 16 && exp.length === 5 && cvv.length === 3);
        } else {
            btn.disabled = false;
        }
    }

    // Auto-format MM/YY pentru card
    document.getElementById('card_exp').addEventListener('input', function (e) {
        let val = e.target.value.replace(/\D/g, '');
        if (val.length > 2) val = val.substring(0,2) + '/' + val.substring(2,4);
        e.target.value = val;
    });

    ['card_nr', 'card_exp', 'card_cvv'].forEach(id => {
        document.getElementById(id).addEventListener('input', validateForm);
    });

    // Majusculă automată la nume
    document.getElementById('nume').addEventListener('blur', function() {
        this.value = this.value.replace(/\b\w/g, l => l.toUpperCase());
    });

    // Verificare coș gol
    if(cos.length === 0 && !document.body.innerText.includes('succes')) {
        alert("Coșul este gol!");
        window.location.href = 'index.php';
    }
</script>

</body>
</html>