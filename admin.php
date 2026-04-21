<?php
include 'config.php';

$mesaj = "";
$view = isset($_GET['view']) ? $_GET['view'] : "menu"; 

// --- LOGICA PENTRU ADĂUGARE ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actiune_adaugare'])) {
    $nume = $conn->real_escape_string($_POST['nume']);
    $cod = $conn->real_escape_string($_POST['cod_produs']);
    $categorie = $conn->real_escape_string($_POST['categorie']);
    $pret = $_POST['pret'];
    $discount = intval($_POST['discount']); // Preluare discount
    $detalii = $conn->real_escape_string($_POST['detalii']);
    
    $nume_imagine = ""; 
    if (isset($_FILES['imagine_fisier']) && $_FILES['imagine_fisier']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . time() . "_" . basename($_FILES["imagine_fisier"]["name"]); 
        if (move_uploaded_file($_FILES["imagine_fisier"]["tmp_name"], $target_file)) {
            $nume_imagine = $target_file;
        }
    }

    // Adăugare coloana discount în INSERT
    $sql = "INSERT INTO produse (cod_produs, nume, categorie, pret, discount, imagine, detalii) 
            VALUES ('$cod', '$nume', '$categorie', '$pret', '$discount', '$nume_imagine', '$detalii')";

    if ($conn->query($sql) === TRUE) {
        $mesaj = "<div class='alert success'>Produsul [$cod] a fost adăugat! ✅</div>";
    } else {
        $mesaj = "<div class='alert error'>Eroare: " . $conn->error . "</div>";
    }
}

// --- LOGICA PENTRU ACTUALIZARE (UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actiune_modificare'])) {
    $id = intval($_POST['id_produs']);
    $nume = $conn->real_escape_string($_POST['nume']);
    $cod = $conn->real_escape_string($_POST['cod_produs']);
    $categorie = $conn->real_escape_string($_POST['categorie']);
    $pret = $_POST['pret'];
    $discount = intval($_POST['discount']); // Preluare discount
    $detalii = $conn->real_escape_string($_POST['detalii']);
    
    if (isset($_FILES['imagine_fisier']) && $_FILES['imagine_fisier']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . time() . "_" . basename($_FILES["imagine_fisier"]["name"]); 
        if (move_uploaded_file($_FILES["imagine_fisier"]["tmp_name"], $target_file)) {
            $nume_imagine = $target_file;
            $sql = "UPDATE produse SET cod_produs='$cod', nume='$nume', categorie='$categorie', pret='$pret', discount='$discount', imagine='$nume_imagine', detalii='$detalii' WHERE id=$id";
        }
    } else {
        $sql = "UPDATE produse SET cod_produs='$cod', nume='$nume', categorie='$categorie', pret='$pret', discount='$discount', detalii='$detalii' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        $mesaj = "<div class='alert success'>Produsul a fost actualizat cu succes! ✅</div>";
    } else {
        $mesaj = "<div class='alert error'>Eroare la actualizare: " . $conn->error . "</div>";
    }
}

// --- LOGICA PENTRU ȘTERGERE ---
if (isset($_GET['sterge_id'])) {
    $id = intval($_GET['sterge_id']);
    $sql = "DELETE FROM produse WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: admin.php?view=gestioneaza&status=deleted");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Admin - Prima Market</title>
    <style>
        :root { --p-dark: #2d5a27; --p-light: #76bc21; --bg: #f4f7f4; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; padding: 20px; color: #333; }
        .container { max-width: 700px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: var(--p-dark); border-bottom: 2px solid var(--p-light); padding-bottom: 10px; }
        
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px; }
        .menu-btn { padding: 40px 20px; text-align: center; background: white; border: 2px solid var(--p-dark); border-radius: 15px; cursor: pointer; text-decoration: none; color: var(--p-dark); font-weight: bold; transition: 0.3s; }
        .menu-btn:hover { background: var(--p-dark); color: white; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: var(--p-dark); }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-main { background: var(--p-dark); color: white; border: none; padding: 15px; width: 100%; border-radius: 30px; cursor: pointer; font-weight: bold; }
        .btn-main:hover { background: var(--p-light); }
        
        .preview-img { width: 100%; height: 150px; border: 2px dashed var(--p-light); margin: 10px 0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        #imagePreview { max-width: 100%; max-height: 100%; }

        .prod-list-item { display: grid; grid-template-columns: 1fr auto auto; gap: 10px; align-items: center; padding: 10px; border-bottom: 1px solid #eee; }
        .edit-link { color: #2d5a27; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .delete-link { color: #d9534f; text-decoration: none; font-weight: bold; }
        .alert { padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .back { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; }
        .current-img-hint { font-size: 12px; color: #666; margin-top: 5px; }
        .badge-discount { background: #e74c3c; color: white; padding: 2px 8px; border-radius: 5px; font-size: 12px; margin-left: 10px; }
    </style>
</head>
<body>

<div class="container">
    
    <?php if($view == "menu"): ?>
        <h2>Panou Administrare</h2>
        <div class="menu-grid">
            <a href="?view=adauga" class="menu-btn">➕<br>Adaugă Produs</a>
            <a href="?view=gestioneaza" class="menu-btn">⚙️<br>Gestionare / Ștergere</a>
        </div>
        <a href="index.php" class="back">← Mergi la Site</a>

    <?php elseif($view == "adauga"): ?>
        <h2>Adăugare Produs Nou</h2>
        <?php echo $mesaj; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="actiune_adaugare" value="1">
            <div class="form-group">
                <label>Nume Produs</label>
                <input type="text" name="nume" required>
            </div>
            <div class="form-group">
                 <label>Cod Produs</label>
                <input type="text" name="cod_produs" placeholder="Ex: PM-101" required>
            </div>
            <div class="form-group">
                <label>Imagine</label>
                <input type="file" name="imagine_fisier" id="fileInput" accept="image/*" required>
                <div class="preview-img"><img src="" id="imagePreview" style="display:none;"></div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div class="form-group" style="flex: 2;">
                    <label>Preț (LEI)</label>
                    <input type="number" step="0.01" name="pret" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Discount (%)</label>
                    <input type="number" name="discount" min="0" max="100" value="0">
                </div>
            </div>
            <div class="form-group">
                <label>Categorie</label>
                <select name="categorie">
                    <option value="Legume">Legume</option>
                    <option value="Fructe">Fructe</option>
                    <option value="Carne">Carne</option>
                    <option value="Lactate">Lactate</option>
                    <option value="Bauturi">Băuturi</option>
                    <option value="Panificatie">Panificație</option>
                    <option value="Curatenie">Curățenie</option>
                    <option value="Rechizite">Rechizite</option>
                </select>
            </div>
            <div class="form-group">
                <label>Detalii</label>
                <textarea name="detalii"></textarea>
            </div>
            <button type="submit" class="btn-main">Salvează Produsul</button>
        </form>
        <a href="?view=menu" class="back">← Înapoi la Meniu</a>

    <?php elseif($view == "modifica"): 
        $id = intval($_GET['id']);
        $res = $conn->query("SELECT * FROM produse WHERE id = $id");
        $p = $res->fetch_assoc();
    ?>
        <h2>Modificare Produs: <?php echo $p['nume']; ?></h2>
        <?php echo $mesaj; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="actiune_modificare" value="1">
            <input type="hidden" name="id_produs" value="<?php echo $p['id']; ?>">
            
            <div class="form-group">
                <label>Nume Produs</label>
                <input type="text" name="nume" value="<?php echo $p['nume']; ?>" required>
            </div>
            <div class="form-group">
                 <label>Cod Produs</label>
                <input type="text" name="cod_produs" value="<?php echo $p['cod_produs']; ?>" required>
            </div>
            <div class="form-group">
                <label>Imagine</label>
                <input type="file" name="imagine_fisier" id="fileInput" accept="image/*">
                <div class="preview-img">
                    <img src="<?php echo $p['imagine']; ?>" id="imagePreview">
                </div>
                <p class="current-img-hint">Imagine actuală: <?php echo $p['imagine']; ?></p>
            </div>
            <div style="display: flex; gap: 10px;">
                <div class="form-group" style="flex: 2;">
                    <label>Preț (LEI)</label>
                    <input type="number" step="0.01" name="pret" value="<?php echo $p['pret']; ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Discount (%)</label>
                    <input type="number" name="discount" min="0" max="100" value="<?php echo $p['discount']; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Categorie</label>
                <select name="categorie">
                    <option value="Legume" <?php if($p['categorie'] == 'Legume') echo 'selected'; ?>>Legume</option>
                    <option value="Fructe" <?php if($p['categorie'] == 'Fructe') echo 'selected'; ?>>Fructe</option>
                    <option value="Carne" <?php if($p['categorie'] == 'Carne') echo 'selected'; ?>>Carne</option>
                    <option value="Lactate" <?php if($p['categorie'] == 'Lactate') echo 'selected'; ?>>Lactate</option>
                    <option value="Bauturi" <?php if($p['categorie'] == 'Bauturi') echo 'selected'; ?>>Băuturi</option>
                    <option value="Panificatie" <?php if($p['categorie'] == 'Panificatie') echo 'selected'; ?>>Panificație</option>
                    <option value="Curatenie" <?php if($p['categorie'] == 'Curatenie') echo 'selected'; ?>>Curățenie</option>
                    <option value="Rechizite" <?php if($p['categorie'] == 'Rechizite') echo 'selected'; ?>>Rechizite</option>
                </select>
            </div>
            <div class="form-group">
                <label>Detalii</label>
                <textarea name="detalii"><?php echo $p['detalii']; ?></textarea>
            </div>
            <button type="submit" class="btn-main">Actualizează Produsul</button>
        </form>
        <a href="?view=gestioneaza" class="back">← Înapoi la Listă</a>

    <?php elseif($view == "gestioneaza"): ?>
        <h2>Gestionare Produse</h2>
        <?php if(isset($_GET['status'])) echo "<div class='alert success'>Operațiune reușită!</div>"; ?>

        <form method="GET" action="admin.php" style="display: flex; gap: 10px; margin-bottom: 20px;">
            <input type="hidden" name="view" value="gestioneaza">
            <input type="text" name="search_admin" placeholder="Caută după nume sau cod..." 
                   value="<?php echo isset($_GET['search_admin']) ? htmlspecialchars($_GET['search_admin']) : ''; ?>"
                   style="flex-grow: 1; padding: 10px; border-radius: 30px; border: 1px solid var(--p-dark);">
            <button type="submit" style="background: var(--p-dark); color: white; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer;">
                🔍 Caută
            </button>
        </form>
        
        <div style="margin-top: 10px;">
            <?php
            $search_term = isset($_GET['search_admin']) ? $conn->real_escape_string($_GET['search_admin']) : "";
            
            // Preluăm și coloana discount pentru afișare în listă
            $sql_admin = "SELECT id, nume, cod_produs, discount FROM produse";
            if ($search_term != "") {
                $sql_admin .= " WHERE nume LIKE '%$search_term%' OR cod_produs LIKE '%$search_term%'";
            }
            $sql_admin .= " ORDER BY id DESC";
            
            $res = $conn->query($sql_admin);

            if ($res->num_rows > 0):
                while($p = $res->fetch_assoc()):
                ?>
                    <div class="prod-list-item">
                        <span>
                            <strong>[<?php echo $p['cod_produs']; ?>]</strong> <?php echo $p['nume']; ?>
                            <?php if($p['discount'] > 0): ?>
                                <span class="badge-discount">-<?php echo $p['discount']; ?>%</span>
                            <?php endif; ?>
                        </span>
                        <div>
                            <a href="?view=modifica&id=<?php echo $p['id']; ?>" class="edit-link">✏️ Modifică</a>
                            <a href="?sterge_id=<?php echo $p['id']; ?>" class="delete-link" onclick="return confirm('Ești sigur că vrei să ștergi?')">🗑️ Șterge</a>
                        </div>
                    </div>
                <?php 
                endwhile; 
            else:
                echo "<p style='text-align:center; color:#999;'>Niciun produs găsit pentru această căutare.</p>";
            endif;
            ?>
        </div>
        <a href="?view=menu" class="back">← Înapoi la Meniu</a>
    <?php endif; ?>

</div>

<script>
    const fInput = document.getElementById('fileInput');
    if(fInput) {
        fInput.addEventListener('change', function() {
            const imgP = document.getElementById('imagePreview');
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) { 
                    imgP.src = e.target.result; 
                    imgP.style.display = 'block'; 
                }
                reader.readAsDataURL(file);
            }
        });
    }
</script>

</body>
</html>