<?php session_start(); ?>
<?php
include 'config.php';

// 1. Luăm numele tuturor produselor pentru bara de căutare (FĂRĂ AFISARE AICI)
$sql = "SELECT nume FROM produse";
$result = $conn->query($sql);
$produse_db = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $produse_db[] = $row['nume'];
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Prima Market - Varietate mai aproape!</title>
    <style>
        :root { 
            --prima-green-dark: #2d5a27; 
            --prima-green-light: #76bc21; 
            --light-bg: #f4f7f4; 
            --white: #ffffff; 
            --shadow: 0 4px 12px rgba(0,0,0,0.08); 
            --border-color: #e0e6e0; 
        }

        body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; background-color: var(--white); color: #333; }
        header { background-color: var(--prima-green-dark); padding: 15px 5%; color: white; position: sticky; top: 0; z-index: 1000; box-shadow: var(--shadow); }
        .top-nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .logo img { height: 100px; cursor: pointer; transition: 0.3s; }
        .nav-actions { display: flex; gap: 15px; align-items: center; }
        
        .cart-icon { position: relative; cursor: pointer; font-size: 22px; background: rgba(255,255,255,0.1); padding: 8px; border-radius: 50%; }
        .cart-count { position: absolute; top: -5px; right: -5px; background: var(--prima-green-light); color: white; font-size: 11px; padding: 2px 7px; border-radius: 50%; font-weight: bold; border: 2px solid var(--prima-green-dark); }
        
        .search-wrapper { background: white; border-radius: 50px; position: relative; max-width: 800px; margin: 0 auto; display: flex; align-items: center; padding: 5px 20px; height: 45px; box-shadow: var(--shadow); }
        .search-input-box { flex-grow: 1; border: none; font-size: 16px; outline: none; color: #333; }
        .suggestions-panel { display: none; position: absolute; top: 110%; left: 0; width: 100%; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.15); z-index: 1000; border-radius: 15px; overflow: hidden; }
        .suggestion-item { display: flex; align-items: center; padding: 12px 20px; cursor: pointer; border-bottom: 1px solid #f5f5f5; color: var(--prima-green-dark); font-weight: 500; }

        .dropdown { position: relative; display: inline-block; }
        .btn-nav-toggle { background: var(--prima-green-light); border: none; color: white; padding: 10px 20px; border-radius: 20px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .dropdown-content { display: none; position: absolute; background-color: white; min-width: 200px; box-shadow: 0px 8px 16px rgba(0,0,0,0.15); z-index: 1100; border-radius: 12px; top: 100%; left: 0; overflow: hidden; animation: fadeInMenu 0.3s ease; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-content a { color: var(--prima-green-dark); padding: 12px 20px; text-decoration: none; display: block; font-weight: bold; border-bottom: 1px solid #f1f1f1; }
        .dropdown-content a:hover { background-color: #f0f9f0; color: var(--prima-green-light); }
        @keyframes fadeInMenu { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .hero-section { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; padding: 30px 5%; }
        .main-promo { background: linear-gradient(135deg, #ffffff 0%, #f0fdf0 100%); padding: 40px; border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; border-radius: 20px; box-shadow: var(--shadow); }
        .side-promos { display: flex; flex-direction: column; gap: 20px; }
        .promo-card { padding: 25px; color: white; height: 180px; display: flex; flex-direction: column; justify-content: space-between; border-radius: 20px; box-shadow: var(--shadow); }
        .green-dark-card { background-color: var(--prima-green-dark); }
        .green-light-card { background-color: var(--prima-green-light); }
        .magazin-select { width: 100%; padding: 10px; margin-top: 10px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: white; font-weight: bold; cursor: pointer; }
        .magazin-select option { color: #333; }
        .btn-action { background: var(--prima-green-dark); color: white; border: none; padding: 12px 25px; font-weight: bold; cursor: pointer; border-radius: 30px; }

        .recent-section { padding: 0 5% 30px; }
        .slider-container { position: relative; display: flex; align-items: center; gap: 10px; }
        .slider-wrapper { display: flex; gap: 20px; overflow-x: hidden; scroll-behavior: smooth; padding: 10px 5px; width: 100%; }
        .recent-card { min-width: 200px; background: white; border-radius: 15px; padding: 15px; text-align: center; border: 1px solid var(--border-color); box-shadow: var(--shadow); }
        .recent-card img { width: 100%; height: 130px; object-fit: cover; border-radius: 10px; }

        #sideCart { position: fixed; top: 0; right: -400px; width: 350px; height: 100%; background: white; z-index: 2001; transition: 0.4s; box-shadow: -5px 0 15px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        #cartOverlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; }

        /* FLIP BUTTON CSS */
        .details-flip-container {
            perspective: 1000px;
            width: 100%;
            height: 40px;
            margin-top: 10px;
        }

        .details-flip-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.6s;
            transform-style: preserve-3d;
            cursor: pointer;
        }

        .details-flip-container:hover .details-flip-inner {
            transform: rotateX(180deg);
        }

        .flip-front, .flip-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 30px;
            font-weight: bold;
            font-size: 14px;
        }

        .flip-front { background: white; color: var(--prima-green-dark); }
        .flip-back { background: var(--prima-green-light); color: white; transform: rotateX(180deg); }

        .slider-wrapper { display: flex; gap: 20px; overflow-x: hidden; scroll-behavior: smooth; padding: 15px 5px; align-items: stretch; }
        .recent-card { min-width: 200px; max-width: 200px; background: white; border-radius: 15px; padding: 15px; display: flex; flex-direction: column; justify-content: space-between; text-align: center; border: 1px solid var(--border-color); box-shadow: var(--shadow); transition: 0.3s; }
        .recent-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; }
        .recent-card h4 { margin: 10px 0; font-size: 15px; height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; color: var(--prima-green-dark); }
        .recent-card .price-box { margin-top: auto; margin-bottom: 10px; min-height: 50px; display: flex; flex-direction: column; justify-content: center; }
        
        .user-dropdown { position: relative; display: inline-block; }
        .user-dropdown-content { display: none; position: absolute; right: 0; background-color: white; min-width: 180px; box-shadow: 0px 8px 16px rgba(0,0,0,0.2); z-index: 1100; border-radius: 12px; top: 100%; overflow: hidden; padding: 10px 0; animation: fadeInMenu 0.3s ease; }
        .user-dropdown:hover .user-dropdown-content { display: block; }
        .user-dropdown-content a { color: var(--prima-green-dark); padding: 12px 20px; text-decoration: none; display: block; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .user-dropdown-content a:hover { background-color: #f0f9f0; color: var(--prima-green-light); }
        .dropdown-divider { height: 1px; background-color: #eee; margin: 5px 0; }
        .user-icon, .cart-icon { font-size: 24px; padding: 10px; background: rgba(255,255,255,0.1); border-radius: 50%; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; box-sizing: border-box; }

        @media (max-width: 768px) {
            header { padding: 10px 3%; }
            .top-nav { flex-wrap: wrap; }
            .logo img { height: 60px; }
            .btn-nav-toggle { padding: 8px 12px; font-size: 13px; }
            .hero-section { grid-template-columns: 1fr; padding: 15px 3%; }
            .main-promo { padding: 20px; }
            .main-promo h1 { font-size: 24px !important; }
            .recent-card { min-width: 160px; max-width: 160px; padding: 10px; }
            #sideCart { width: 85%; right: -90%; }
            .btn-action, .btn-final, .add-btn { padding: 15px; font-size: 16px; }
        }

        /* AI Chat CSS */
        #ai-chat-container { position: fixed; bottom: 20px; left: 20px; z-index: 3000; font-family: 'Segoe UI', sans-serif; }
        #ai-chat-toggle { background: var(--prima-green-dark); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.2); font-size: 24px; transition: 0.3s; }
        #ai-chat-toggle:hover { transform: scale(1.1); background: var(--prima-green-light); }
        
        #ai-chat-window { display: none; position: absolute; bottom: 80px; left: 0; width: 320px; height: 450px; background: white; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.2); flex-direction: column; overflow: hidden; border: 1px solid #ddd; }
        .chat-header { background: var(--prima-green-dark); color: white; padding: 15px; font-weight: bold; display: flex; justify-content: space-between; align-items: center; }
        #chat-messages { flex-grow: 1; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #f9f9f9; }
        
        .msg { padding: 8px 12px; border-radius: 12px; max-width: 80%; font-size: 14px; line-height: 1.4; }
        .msg-user { align-self: flex-end; background: var(--prima-green-light); color: white; border-bottom-right-radius: 2px; }
        .msg-bot { align-self: flex-start; background: #eee; color: #333; border-bottom-left-radius: 2px; }
        
        .chat-input-area { padding: 10px; border-top: 1px solid #eee; display: flex; gap: 5px; background: white; }
        .chat-input-area input { flex-grow: 1; border: 1px solid #ddd; padding: 8px; border-radius: 20px; outline: none; }
        .chat-input-area button { background: var(--prima-green-dark); color: white; border: none; padding: 8px 15px; border-radius: 50%; cursor: pointer; }
        .ai-preview-card {
    background: white;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    margin-top: 10px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    max-width: 200px;
}

.ai-preview-card img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 5px;
}

.ai-preview-card b {
    display: block;
    font-size: 14px;
    margin: 5px 0;
    color: var(--prima-green-dark);
}

.ai-preview-card span {
    display: block;
    color: var(--prima-green-light);
    font-weight: bold;
    margin-bottom: 8px;
}

.ai-preview-card a {
    display: inline-block !important;
    background-color: #2d5a27 !important; /* Verde închis */
    color: white !important;
    padding: 8px 15px !important;
    text-decoration: none !important;
    border-radius: 5px !important;
    font-weight: bold !important;
    margin-top: 10px !important;
    cursor: pointer !important;
}
.ai-preview-card a:hover {
    background-color: #76bc21 !important; /* Verde deschis la hover */
}
   </style>
</head>
<body>

<header>
    <div id="ai-chat-container">
        <div id="ai-chat-window">
            <div class="chat-header">
                <span>🤖 Asistent Prima</span>
                <div>
                    <span onclick="clearChatHistory()" style="cursor:pointer; margin-right: 15px; font-size: 14px;" title="Șterge istoricul">🗑️</span>
                    <span onclick="toggleAIChat()" style="cursor:pointer; font-size: 18px;">×</span>
                </div>
            </div>
            <div id="chat-messages">
                </div>
            <div class="chat-input-area">
                <input type="text" id="ai-input" placeholder="Întreabă ceva...">
                <button onclick="sendAIMessage()">➤</button>
            </div>
        </div>
        <div id="ai-chat-toggle" onclick="toggleAIChat()">🤖</div>
    </div>

    <div class="top-nav">
        <div class="logo"><img src="prima.png" alt="Prima Market" onclick="window.location.href='index.php'"></div>
        <div class="nav-actions">
            <div class="user-dropdown">
                <div class="user-icon">👤</div>
                <div class="user-dropdown-content">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <p style="margin: 0; padding: 10px 20px; font-size: 12px; color: #888;">Salut, <?php echo $_SESSION['user_nume']; ?>!</p>
                        <div class="dropdown-divider"></div>
                        <a href="comenzile_mele.php">📦 Comenzile mele</a>
                        <a href="setari.php">⚙️ Setări cont</a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" style="color: #d9534f;">🚪 Deconectare</a>
                    <?php else: ?>
                        <a href="login.php">🔑 Autentificare</a>
                        <div class="dropdown-divider"></div>
                        <a href="register.php">📝 Creare cont nou</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="cart-icon" id="cartTrigger">
                🛒 <span class="cart-count" id="cartCount">0</span>
            </div>
            <div class="nav-buttons">
                <div class="dropdown">
                    <button class="btn-nav-toggle">Produsele Noastre ▼</button>
                    <div class="dropdown-content">
                        <a href="produse.php">🔍 Vezi toate</a>
                        <a href="produse.php?categorie=Fructe">🍎 Fructe</a>
                        <a href="produse.php?categorie=Legume">🥬 Legume</a>
                        <a href="produse.php?categorie=Lactate">🥛 Lactate</a>
                        <a href="produse.php?categorie=Carne">🥩 Carne</a>
                        <a href="produse.php?categorie=Bauturi">🍷 Băuturi</a>
                        <a href="produse.php?categorie=Panificatie">🍞 Panificație</a>
                        <a href="produse.php?categorie=Curatenie">🧼 Curățenie</a>
                        <a href="produse.php?categorie=Rechizite">✏️ Rechizite</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="search-wrapper" id="searchWrapper">
        <input type="text" class="search-input-box" id="mainSearch" placeholder="Caută produse..." autocomplete="off">
        <div class="search-icon-right">🔍</div>
        <div class="suggestions-panel" id="suggestions">
            <div id="resultsList"></div>
        </div>
    </div>
</header>

<section class="hero-section">
    <div class="main-promo">
        <div>
            <p style="color: var(--prima-green-dark); font-weight: bold;">PROSPEȚIME DE LA PRIMA</p>
            <h1 style="font-size: 38px; color: var(--prima-green-dark);">VARIETATE MAI APROAPE!</h1>
        </div>
    </div>

    <div class="side-promos">
        <div class="promo-card green-dark-card">
            <div>
                <h3 style="margin: 0;">
                    <span style="font-size: 13px; opacity: 0.8; display: block;">MAGAZINUL</span>
                    <span id="orasDinamic" style="font-size: 26px; font-weight: 900; display: block; text-transform: uppercase;">CĂLINEȘTI</span>
                </h3>
                <select id="selectMagazin" class="magazin-select">
                    <option value="Călinești">Prima Market Călinești</option>
                    <option value="Pitești">Prima Market Pitești</option>
                    <option value="Vrănești">Prima Market Vrănești</option>
                    <option value="Priboieni">Prima Market Priboieni</option>
                    <option value="Topoloveni">Prima Market Topoloveni</option>
                </select>
            </div>
            <div class="details-flip-container">
                <div class="details-flip-inner">
                    <div class="flip-front">Detalii</div>
                    <div class="flip-back">🕒 07:00 - 22:00</div>
                </div>
            </div>
        </div>
        
        <div class="promo-card green-light-card">
    <h3>COȘURI CADOU<br>PENTRU PAȘTE</h3>
    <button class="btn-action" 
            style="background: var(--prima-green-dark);" 
            onclick="window.location.href='gaseste_oferta.php'">
    Vezi Oferta
    </button>
</div>
    </div>
</section>

<section class="recent-section">
    <h2 style="color: var(--prima-green-dark); border-left: 5px solid var(--prima-green-light); padding-left: 15px; margin-bottom: 20px;">PRODUSE RECENT ADĂUGATE</h2>
    <div class="slider-container">
        <button onclick="moveSlider(-1)" style="border:none; background:var(--prima-green-dark); color:white; width:35px; height:35px; border-radius:50%; cursor:pointer;">&#10094;</button>
        <div class="slider-wrapper" id="recentSlider">
            <?php
            // AFISAREA PRODUSELOR CU DISCOUNT CALCULAT
            $res = $conn->query("SELECT * FROM produse ORDER BY id DESC LIMIT 10");
            while($p = $res->fetch_assoc()): 
                $pret_initial = $p['pret'];
                $discount = $p['discount'];
                $pret_final = $pret_initial;

                if ($discount > 0) {
                    $pret_final = $pret_initial - ($pret_initial * ($discount / 100));
                }
            ?>
                <div class="recent-card">
                    <a href="detalii_produs.php?id=<?= $p['id'] ?>" style="text-decoration:none; color:inherit;">
                        <img src="<?= $p['imagine'] ?>" alt="<?= $p['nume'] ?>">
                        <h4 style="margin:10px 0; height:40px; overflow:hidden;"><?= $p['nume'] ?></h4>
                        
                        <div style="margin-bottom:10px;">
                            <?php if ($discount > 0): ?>
                                <span style="text-decoration: line-through; color: gray; font-size: 13px;"><?= number_format($pret_initial, 2) ?> LEI</span><br>
                                <span style="color: red; font-weight: bold; font-size: 17px;"><?= number_format($pret_final, 2) ?> LEI</span>
                                <span style="background: red; color: white; padding: 1px 4px; border-radius: 4px; font-size: 11px;">-<?= $discount ?>%</span>
                            <?php else: ?>
                                <span style="font-weight: bold; font-size: 17px; color: var(--prima-green-dark);"><?= number_format($pret_initial, 2) ?> LEI</span>
                            <?php endif; ?>
                        </div>
                    </a>
                    <button class="btn-action" style="width:100%; font-size:12px; padding:8px;" 
                            onclick="addToCart(<?= $p['id'] ?>, '<?= addslashes($p['nume']) ?>', <?= $pret_final ?>, '<?= $p['imagine'] ?>')">
                        Adaugă +
                    </button>
                </div>
            <?php endwhile; ?>
        </div>
        <button onclick="moveSlider(1)" style="border:none; background:var(--prima-green-dark); color:white; width:35px; height:35px; border-radius:50%; cursor:pointer;">&#10095;</button>
    </div>
</section>

<div id="cartOverlay" onclick="toggleCart()"></div>
<div id="sideCart">
    <div style="padding:20px; background:var(--prima-green-dark); color:white; display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0; font-size:18px;">Coșul tău</h2>
        <span onclick="toggleCart()" style="cursor:pointer; font-size:24px;">&times;</span>
    </div>
    <div id="cartItemsList" style="flex-grow:1; overflow-y:auto; padding:20px;"></div>
    <div style="padding:20px; border-top:1px solid #eee;">
        <div style="display:flex; justify-content:space-between; margin-bottom:15px; font-weight:bold;">
            <span>Total:</span>
            <span id="cartTotalValue">0.00 LEI</span>
        </div>
        <button onclick="window.location.href='finalizare_comanda.php'" style="width:100%; background:var(--prima-green-dark); color:white; border:none; padding:15px; border-radius:30px; font-weight:bold; cursor:pointer;">FINALIZARE</button>
    </div>
</div>

<script>
    // --- MAGIA PENTRU COȘUL DE CUMPĂRĂTURI ---
    function toggleCart() {
        const c = document.getElementById('sideCart'), o = document.getElementById('cartOverlay');
        if(c.style.right === "0px") { c.style.right = "-400px"; o.style.display = "none"; }
        else { renderSideCart(); c.style.right = "0px"; o.style.display = "block"; }
    }

    function renderSideCart() {
        const list = document.getElementById('cartItemsList'), tv = document.getElementById('cartTotalValue');
        let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [], sum = 0;
        list.innerHTML = '';
        cos.forEach((p, i) => {
            sum += p.pret * p.cantitate;
            list.innerHTML += `<div style="display:flex; gap:10px; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;">
                <img src="${p.imagine}" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                <div style="flex-grow:1;"><h4 style="margin:0; font-size:13px;">${p.nume}</h4><p style="margin:2px 0; font-size:11px;">${p.pret} LEI x ${p.cantitate}</p>
                <span onclick="removeItem(${i})" style="color:red; font-size:10px; cursor:pointer;">Șterge</span></div></div>`;
        });
        tv.textContent = sum.toFixed(2) + " LEI";
    }

    function addToCart(id, nume, pret, imagine) {
        let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
        let idx = cos.findIndex(x => x.id === id);
        if(idx !== -1) cos[idx].cantitate++; else cos.push({id, nume, pret, imagine, cantitate:1});
        localStorage.setItem('cos_cumparaturi', JSON.stringify(cos));
        updateBadge(); toggleCart();
    }

    function removeItem(i) {
        let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
        cos.splice(i, 1); localStorage.setItem('cos_cumparaturi', JSON.stringify(cos));
        renderSideCart(); updateBadge();
    }

    function updateBadge() {
        let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
        document.getElementById('cartCount').textContent = cos.reduce((a, b) => a + b.cantitate, 0);
    }

    document.getElementById('cartTrigger').onclick = toggleCart;
    updateBadge();

    // --- MAGIA PENTRU SLIDER ---
    function moveSlider(d) {
        const slider = document.getElementById('recentSlider');
        const scrollAmount = 220; 
        if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth && d === 1) {
            slider.scrollLeft = 0;
        } else {
            slider.scrollLeft += d * scrollAmount;
        }
    }

    let autoScroll = setInterval(() => { moveSlider(1); }, 3000); 

    const sliderContainer = document.querySelector('.slider-container');
    sliderContainer.addEventListener('mouseenter', () => { clearInterval(autoScroll); });
    sliderContainer.addEventListener('mouseleave', () => { autoScroll = setInterval(() => { moveSlider(1); }, 3000); });

    // --- MAGIA PENTRU SEARCH ---
    let lp = <?= json_encode($produse_db); ?>;
    document.getElementById('mainSearch').oninput = function() {
        let q = this.value.toLowerCase().trim(), res = document.getElementById('resultsList'), pan = document.getElementById('suggestions');
        res.innerHTML = '';
        if(q.length > 0) {
            let f = lp.filter(x => x.toLowerCase().includes(q));
            f.slice(0, 5).forEach(x => {
                let d = document.createElement('div'); d.className = 'suggestion-item'; d.textContent = x;
                d.onclick = () => window.location.href = `produse.php?cautare=${encodeURIComponent(x)}`;
                res.appendChild(d);
            });
            pan.style.display = 'block';
        } else pan.style.display = 'none';
    };

    // --- MAGIA PENTRU SELECTARE MAGAZIN ---
    const sel = document.getElementById('selectMagazin');
    const el = document.getElementById('orasDinamic');
    const magazinSalvat = localStorage.getItem('magazinFavorit');
    if (magazinSalvat) { sel.value = magazinSalvat; el.textContent = magazinSalvat.toUpperCase(); }
    sel.addEventListener('change', function() {
        el.textContent = this.value.toUpperCase();
        localStorage.setItem('magazinFavorit', this.value);
    });

    // --- DROPDOWN MOBILE ---
    document.addEventListener("DOMContentLoaded", function() {
        if (window.innerWidth < 768) {
            document.querySelectorAll('.dropdown, .user-dropdown').forEach(item => {
                item.addEventListener('click', function(e) {
                    if (e.target.tagName !== 'A') {
                        const content = this.querySelector('.dropdown-content, .user-dropdown-content');
                        if (content) {
                            const isVisible = content.style.display === 'block';
                            content.style.display = isVisible ? 'none' : 'block';
                        }
                    }
                });
            });
        }
    });

    // ==========================================
    // LOGICĂ CHATBOT AI CU SALVARE ÎN LOCALSTORAGE
    // ==========================================
    const CHAT_STORAGE_KEY = 'prima_chat_history';

    // 1. Încărcăm istoricul la deschiderea paginii
    function loadChatHistory() {
        const container = document.getElementById('chat-messages');
        let history = JSON.parse(localStorage.getItem(CHAT_STORAGE_KEY));

        if (history && history.length > 0) {
            container.innerHTML = ''; // Curățăm
            history.forEach(msg => {
                container.innerHTML += `<div class="msg msg-${msg.role}">${msg.text}</div>`;
            });
            container.scrollTop = container.scrollHeight;
        } else {
            container.innerHTML = `<div class="msg msg-bot">Salut! Sunt asistentul tău de la Prima Market. Cum te pot ajuta?</div>`;
        }
    }

    // 2. Funcție pentru salvarea unui mesaj nou
    function saveMessage(role, text) {
        let history = JSON.parse(localStorage.getItem(CHAT_STORAGE_KEY)) || [];
        if (history.length === 0) {
            history.push({ role: 'bot', text: 'Salut! Sunt asistentul tău de la Prima Market. Cum te pot ajuta?' });
        }
        history.push({ role: role, text: text });
        localStorage.setItem(CHAT_STORAGE_KEY, JSON.stringify(history));
    }

    // 3. Funcția principală de trimitere a mesajului
    async function sendAIMessage() {
    const input = document.getElementById('ai-input');
    const container = document.getElementById('chat-messages');
    const text = input.value.trim();

    if (!text) return;

    // 1. Preluăm istoricul existent pentru "învățare"
    const history = JSON.parse(localStorage.getItem('prima_chat_history')) || [];

    // Afișăm mesajul utilizatorului
    container.innerHTML += `<div class="msg msg-user">${text}</div>`;
    saveMessage('user', text);
    
    input.value = '';
    container.scrollTop = container.scrollHeight;

    const loadingId = "loading-" + Date.now();
    container.innerHTML += `<div class="msg msg-bot" id="${loadingId}">...</div>`;
    container.scrollTop = container.scrollHeight;

    try {
        const response = await fetch('asistent_ai.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                message: text,
                history: history // Trimitem istoricul pentru memorie/învățare
            })
        });
        
        const data = await response.json();
        document.getElementById(loadingId).innerHTML = data.reply;
        saveMessage('bot', data.reply);
        
    } catch (error) {
        document.getElementById(loadingId).innerText = "Eroare de conexiune.";
    }
    
    container.scrollTop = container.scrollHeight;
}

    // 4. Funcția de ștergere a istoricului
    function clearChatHistory() {
        if(confirm("Ești sigur că vrei să ștergi conversația?")) {
            localStorage.removeItem(CHAT_STORAGE_KEY);
            const container = document.getElementById('chat-messages');
            container.innerHTML = `<div class="msg msg-bot">Salut! Sunt asistentul tău de la Prima Market. Cum te pot ajuta?</div>`;
        }
    }

    // 5. Deschidere/Închidere chat
    function toggleAIChat() {
        const win = document.getElementById('ai-chat-window');
        win.style.display = (win.style.display === 'flex') ? 'none' : 'flex';
    }

    // 6. Trimitere cu Enter
    document.getElementById('ai-input')?.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendAIMessage();
        }
    });

    // Încărcăm istoricul când pagina este gata
    loadChatHistory();
    function cautaOfertaPasti() {
    // Redirecționează utilizatorul către pagina de produse
    // Caută automat orice produs care are "Oferta" în denumire
    window.location.href = "produse.php?cautare=Oferta";
}
</script>
</body>
</html>