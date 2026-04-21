<?php
include 'config.php';

$cautare = isset($_GET['cautare']) ? $conn->real_escape_string($_GET['cautare']) : "";
$filtru_cat = isset($_GET['categorie']) ? $conn->real_escape_string($_GET['categorie']) : "";

$sql = "SELECT * FROM produse WHERE 1=1";
if ($cautare != "") { $sql .= " AND nume LIKE '%$cautare%'"; }
if ($filtru_cat != "") { $sql .= " AND categorie = '$filtru_cat'"; }

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Produsele Noastre - PRIMA Market</title>
    <style>
        :root { 
            --prima-green-dark: #2d5a27; 
            --prima-green-light: #76bc21; 
            --light-bg: #f9fbf9; 
            --border: #e0e6e0; 
            --text-dark: #333; 
            --red-discount: #e74c3c;
        }
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: var(--light-bg); margin: 0; }
        
        header {
            background-color: var(--prima-green-dark);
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
            background: var(--prima-green-light);
            color: white;
            font-size: 12px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
            border: 2px solid var(--prima-green-dark);
        }

        .main-container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .section-title { color: var(--prima-green-dark); border-left: 5px solid var(--prima-green-light); padding-left: 15px; margin-bottom: 30px; text-transform: uppercase; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .product-card { background: white; border: 1px solid var(--border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; position: relative; transition: 0.3s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .product-image { width: 100%; height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; border-radius: 8px; overflow: hidden; }
        .product-image img { width: 100%; height: 100%; object-fit: cover; }
        .product-name { font-size: 17px; font-weight: bold; color: var(--prima-green-dark); height: 45px; overflow: hidden; margin: 5px 0; }
        
        /* STILURI PRET SI DISCOUNT */
        .price-container { margin-top: 10px; min-height: 60px; }
        .old-price { text-decoration: line-through; color: #888; font-size: 14px; display: block; }
        .current-price { display: block; color: var(--prima-green-dark); font-size: 24px; font-weight: 900; }
        .current-price.sale { color: var(--red-discount); }
        .discount-badge { 
            position: absolute; top: 10px; right: 10px; 
            background: var(--red-discount); color: white; 
            padding: 4px 8px; border-radius: 6px; 
            font-weight: bold; font-size: 13px; z-index: 10;
        }

        .add-btn { background-color: var(--prima-green-dark); color: white; border: none; padding: 12px; border-radius: 30px; cursor: pointer; margin-top: 15px; font-weight: bold; transition: 0.3s; }
        .add-btn:hover { background-color: var(--prima-green-light); }

        #cartOverlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1999; display: none; }
        #sideCart {
            position: fixed; top: 0; right: -400px; width: 350px; height: 100vh;
            background: white; z-index: 2000; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -5px 0 25px rgba(0,0,0,0.15); display: flex; flex-direction: column;
        }
        .cart-header { padding: 20px; background: var(--prima-green-dark); color: white; display: flex; justify-content: space-between; align-items: center; }
        #cartItemsList { flex-grow: 1; overflow-y: auto; padding: 20px; }
        .cart-footer { padding: 20px; border-top: 2px solid #eee; background: #f9f9f9; }
        .btn-checkout { width: 100%; background: var(--prima-green-dark); color: white; border: none; padding: 15px; border-radius: 30px; font-weight: bold; cursor: pointer; }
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
        <div style="margin-bottom: 20px;"><a href="index.php" style="color: var(--prima-green-dark); text-decoration: none; font-weight: bold;">← ÎNAPOI</a></div>
        
        <h2 class="section-title">
            <?php 
                if ($cautare != "") echo "Rezultate pentru: " . htmlspecialchars($cautare);
                elseif ($filtru_cat != "") echo "Categoria: " . htmlspecialchars($filtru_cat);
                else echo "Produsele noastre proaspete";
            ?>
        </h2>
        
        <div class="products-grid">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $id = $row['id'];
                    $nume = htmlspecialchars($row['nume'], ENT_QUOTES);
                    $pret_initial = $row['pret'];
                    $discount = isset($row['discount']) ? intval($row['discount']) : 0;
                    $imagine = $row['imagine'];

                    // Calcul preț redus
                    $pret_final = $pret_initial;
                    if ($discount > 0) {
                        $pret_final = $pret_initial - ($pret_initial * ($discount / 100));
                    }

                    echo '
                    <div class="product-card">';
                        if ($discount > 0) {
                            echo '<div class="discount-badge">-' . $discount . '%</div>';
                        }
                        echo '
                        <a href="detalii_produs.php?id=' . $id . '" style="text-decoration:none; color:inherit;">
                            <div class="product-image"><img src="' . $imagine . '" alt="' . $nume . '"></div>
                            <div style="font-size:12px; color:var(--prima-green-light); font-weight:bold;">' . $row['categorie'] . '</div>
                            <div class="product-name">' . $nume . '</div>
                        </a>
                        <div class="price-container">';
                            if ($discount > 0) {
                                echo '<span class="old-price">' . number_format($pret_initial, 2) . ' LEI</span>';
                                echo '<span class="current-price sale">' . number_format($pret_final, 2) . ' <small>LEI</small></span>';
                            } else {
                                echo '<span class="current-price">' . number_format($pret_initial, 2) . ' <small>LEI</small></span>';
                            }
                        echo '</div>
                        <button class="add-btn" onclick="addToCart(' . $id . ', \'' . $nume . '\', ' . $pret_final . ', \'' . $imagine . '\')">
                            Adaugă în coș
                        </button>
                    </div>';
                }
            } else { echo "<p>Nu am găsit produse.</p>"; }
            ?>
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
            <div style="display:flex; justify-content:space-between; margin-bottom:15px; font-weight:bold; color:var(--prima-green-dark);">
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
            if (idx !== -1) { cos[idx].cantitate += 1; } 
            else { cos.push({ id, nume, pret, imagine, cantitate: 1 }); }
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