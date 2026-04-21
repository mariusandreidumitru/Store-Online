<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Coșul meu - Prima Market</title>
    <style>
        :root { --p-dark: #2d5a27; --p-light: #76bc21; --bg: #f4f7f4; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); padding: 20px; }
        .cart-container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .cart-item { display: flex; align-items: center; gap: 20px; padding: 15px 0; border-bottom: 1px solid #eee; }
        .cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
        .item-info { flex-grow: 1; }
        .item-info h3 { margin: 0; color: var(--p-dark); }
        .btn-remove { color: #d9534f; cursor: pointer; font-size: 14px; border: none; background: none; font-weight: bold; }
        .total-section { margin-top: 30px; text-align: right; border-top: 2px solid var(--p-dark); padding-top: 20px; }
        .btn-checkout { background: var(--p-dark); color: white; border: none; padding: 15px 30px; border-radius: 30px; font-weight: bold; cursor: pointer; font-size: 18px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>🛍️ Coșul tău de cumpărături</h2>
    <div id="listaCos">
        </div>

    <div class="total-section">
        <h3>Total: <span id="sumaTotala">0.00</span> LEI</h3>
        <button class="btn-checkout" onclick="alert('Comandă plasată (simulare)!')">Finalizează Comanda</button>
        <br><br>
        <a href="produse.php" style="color: var(--p-dark); text-decoration: none;">← Continuă cumpărăturile</a>
    </div>
</div>

<script>
function afiseazaCos() {
    const lista = document.getElementById('listaCos');
    const sumaElement = document.getElementById('sumaTotala');
    let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
    
    lista.innerHTML = '';
    let total = 0;

    if (cos.length === 0) {
        lista.innerHTML = '<p style="text-align:center; color:#888;">Coșul tău este gol momentan.</p>';
    } else {
        cos.forEach((item, index) => {
            const subtotal = item.pret * item.cantitate;
            total += subtotal;

            lista.innerHTML += `
                <div class="cart-item">
                    <img src="${item.imagine}" alt="${item.nume}">
                    <div class="item-info">
                        <h3>${item.nume}</h3>
                        <p>${item.pret} LEI x ${item.cantitate} buc.</p>
                        <button class="btn-remove" onclick="eliminaDinCos(${index})">Elimină</button>
                    </div>
                    <div style="font-weight:bold;">${subtotal.toFixed(2)} LEI</div>
                </div>
            `;
        });
    }
    sumaElement.textContent = total.toFixed(2);
}

function eliminaDinCos(index) {
    let cos = JSON.parse(localStorage.getItem('cos_cumparaturi')) || [];
    cos.splice(index, 1);
    localStorage.setItem('cos_cumparaturi', JSON.stringify(cos));
    afiseazaCos();
}

// Inițializare pagină
afiseazaCos();
</script>

</body>
</html>