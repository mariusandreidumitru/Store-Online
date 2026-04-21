<?php
include 'config.php';

// Preluăm ID-ul produsului din URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM produse WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $p = $result->fetch_assoc();
} else {
    die("Produsul nu a fost găsit!");
}

// Logica de calcul Discount
$pret_initial = $p['pret'];
$discount = isset($p['discount']) ? intval($p['discount']) : 0;
$pret_final = $pret_initial;

if ($discount > 0) {
    $pret_final = $pret_initial - ($pret_initial * ($discount / 100));
}
?>


<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?php echo $p['nume']; ?> - Prima Market</title>
    <style>
        :root { 
            --p-dark: #2d5a27; 
            --p-light: #76bc21; 
            --bg: #f4f7f4; 
            --white: #ffffff;
            --red: #e74c3c;
        }
        
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; }

        /* HEADER FIX */
        header {
            background-color: var(--p-dark);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            color: white;
        }

        .cart-icon {
            cursor: pointer;
            position: relative;
            font-size: 24px;
            background: rgba(255,255,255,0.1);
            padding: 10px;
            border-radius: 50%;
            transition: 0.3s;
        }

        .cart-count {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--p-light);
            color: white;
            font-size: 12px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
            border: 2px solid var(--p-dark);
        }

        /* PAGINA DE DETALII */
        .main-container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        
        .product-wrapper { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 40px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .product-img img { 
            width: 100%; 
            border-radius: 15px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        }

        .info h1 { color: var(--p-dark); margin-top: 0; }
        .cod { color: #888; font-size: 14px; }
        
        /* STILURI PRET SI DISCOUNT */
        .pret-box { margin: 20px 0; }
        .pret-vechi { text-decoration: line-through; color: #888; font-size: 18px; display: block; }
        .pret-actual { font-size: 36px; font-weight: 900; color: var(--p-dark); }
        .pret-actual.red { color: var(--red); }
        .discount-tag { 
            background: var(--red); 
            color: white; 
            padding: 5px 15px; 
            border-radius: 10px; 
            font-size: 18px; 
            font-weight: bold; 
            margin-left: 10px; 
            vertical-align: middle;
        }

        .detalii { line-height: 1.6; color: #555; border-top: 1px solid #eee; padding-top: 20px; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: var(--p-dark); font-weight: bold; }
        .btn-cumpara { background: var(--p-dark); color: white; border: none; padding: 15px 30px; border-radius: 30px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; transition: 0.3s; }
        .btn-cumpara:hover { background: var(--p-light); transform: translateY(-2px); }

        /* SIDE CART STYLES */
        #cartOverlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1999; display: none; }
        #sideCart {
            position: fixed; top: 0; right: -400px; width: 350px; height: 100vh;
            background: white; z-index: 2000; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -5px 0 25px rgba(0,0,0,0.15); display: flex; flex-direction: column;
        }
        .cart-header { padding: 20px; background: var(--p-dark); color: white; display: flex; justify-content: space-between; align-items: center; }
        #cartItemsList { flex-grow: 1; overflow-y: auto; padding: 20px; }
        .cart-footer { padding: 20px; border-top: 2px solid #eee; background: #f9f9f9; }
        .btn-checkout { width: 100%; background: var(--p-dark); color: white; border: none; padding: 15px; border-radius: 30px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

    <header>
        <div style="font-weight: bold; font-size: 20px; cursor: pointer;" onclick="window.location.href='index.php'">PRIMA MARKET</div>
        <div class="cart-icon" onclick="toggleCart()">
            🛒 <span class="cart-count" id="cartCount">0</span>
        </div>
    </header>

    <div class="main-container">
        <a href="produse.php" class="back-btn">← Înapoi la listă</a>

        <div class="product-wrapper">
            <div class="product-img">
                <img src="<?php echo $p['imagine']; ?>" alt="<?php echo $p['nume']; ?>">
            </div>
            
            <div class="info">
                <span class="cod">Cod Produs: <?php echo $p['cod_produs']; ?></span>
                <h1><?php echo $p['nume']; ?></h1>
                <p style="color: var(--p-light); font-weight: bold;"><?php echo $p['categorie']; ?></p>
                
                <div class="pret-box">
                    <?php if ($discount > 0): ?>
                        <span class="pret-vechi"><?php echo number_format($pret_initial, 2); ?> LEI</span>
                        <span class="pret-actual red"><?php echo number_format($pret_final, 2); ?> LEI</span>
                        <span class="discount-tag">-<?php echo $discount; ?>%</span>
                    <?php else: ?>
                        <span class="pret-actual"><?php echo number_format($pret_initial, 2); ?> LEI</span>
                    <?php endif; ?>
                </div>
                
                <div class="detalii">
                    <h3>Descriere Produs:</h3>
                    <p><?php echo nl2br($p['detalii']); ?></p>
                </div>
                
                <button class="btn-cumpara" onclick="addToCart(<?php echo $p['id']; ?>, '<?php echo addslashes($p['nume']); ?>', <?php echo $pret_final; ?>, '<?php echo $p['imagine']; ?>')">
                    Adaugă în coș
                </button>
            </div>
        </div>
    </div>

    <div id="cartOverlay" onclick="toggleCart()"></div>
    <div id="sideCart">
        <div class="cart-header">
            <h2 style="margin:0; font-size:18px;">🛒 Coșul tău</h2>
            <span onclick="toggleCart()" style="cursor:pointer; font-size:28px;">&times;</span>
        </div>
        <div id="cartItemsList"></div>
        <div class="cart-footer">
            <div style="display:flex; justify-content:space-between; margin-bottom:15px; font-weight:bold; color:var(--p-dark);">
                <span>TOTAL:</span>
                <span id="cartTotalValue">0.00 LEI</span>
            </div>
            <button class="btn-checkout" onclick="window.location.href='finalizare_comanda.php'">FINALIZARE COMANDĂ</button>
        </div>
    </div>

    <script>
        function toggleCart() {
            const cart = document.getElementById('sideCart');
            const overlay = document.getElementById('cartOverlay');
            if (cart.style.right === "0px") {
                cart.style.right = "-400px";
                overlay.style.display = "none";
            } else {
                renderSideCart();
                cart.style.right = "0px";
                overlay.style.display = "block";
            }
        }

        function renderSideCart() {
            const listContainer = document.getElementById('cartItemsList');
            const totalContainer = document.getElementById('cartTotalValue');
            let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
            listContainer.innerHTML = '';
            let sumaTotala = 0;

            if (cos.length === 0) {
                listContainer.innerHTML = '<div style="text-align:center; color:#999; margin-top:50px;">Coșul este gol.</div>';
            } else {
                cos.forEach((item, index) => {
                    const subtotal = item.pret * item.cantitate;
                    sumaTotala += subtotal;
                    listContainer.innerHTML += `
                        <div style="display:flex; gap:12px; margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:15px;">
                            <img src="${item.imagine}" style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
                            <div style="flex-grow:1;">
                                <h4 style="margin:0; font-size:14px;">${item.nume}</h4>
                                <p style="margin:5px 0; font-size:12px;">${item.pret} LEI x ${item.cantitate}</p>
                                <span onclick="eliminaItem(${index})" style="color:red; font-size:11px; cursor:pointer; font-weight:bold;">Șterge</span>
                            </div>
                            <div style="font-weight:bold;">${subtotal.toFixed(2)}</div>
                        </div>`;
                });
            }
            totalContainer.textContent = sumaTotala.toFixed(2) + " LEI";
        }

        function addToCart(id, nume, pret, imagine) {
            let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
            const idx = cos.findIndex(item => item.id === id);
            if (idx !== -1) { 
                cos[idx].cantitate += 1; 
            } else { 
                cos.push({ id, nume, pret, imagine, cantitate: 1 }); 
            }
            localStorage.setItem('cos_cumparaturi', JSON.stringify(cos));
            actualizeazaBadgeCos();
            toggleCart();
        }

        function eliminaItem(index) {
            let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
            cos.splice(index, 1);
            localStorage.setItem('cos_cumparaturi', JSON.stringify(cos));
            renderSideCart();
            actualizeazaBadgeCos();
        }

        function actualizeazaBadgeCos() {
            let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
            const total = cos.reduce((sum, item) => sum + item.cantitate, 0);
            document.getElementById('cartCount').textContent = total;
        }

        actualizeazaBadgeCos();
    </script>
</body>
</html>