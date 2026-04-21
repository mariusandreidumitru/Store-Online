<?php
include 'config.php';
header('Content-Type: application/json');

// --- 1. PRELUARE DATE ---
$input = json_decode(file_get_contents('php://input'), true);
$userMessage = isset($input['message']) ? trim($input['message']) : '';
$history = isset($input['history']) ? $input['history'] : [];

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Bună ziua! Cu ce vă pot ajuta astăzi?']);
    exit;
}

// --- 2. CĂUTARE STRICTĂ ÎN BAZA DE DATE ---
$contextExtra = "";
$mesajCurat = $conn->real_escape_string(strtolower($userMessage));

// Extragem cuvinte cheie pentru căutare (peste 2 litere)
$cuvinte = explode(" ", $mesajCurat);
$stopWords = ['vreau', 'pret', 'costa', 'detalii', 'despre', 'aveti', 'unde', 'este'];
$filtrare = array_filter($cuvinte, function($c) use ($stopWords) {
    return strlen($c) > 2 && !in_array($c, $stopWords);
});

if (!empty($filtrare)) {
    $conditii = array_map(function($c) use ($conn) { return "nume LIKE '%$c%'"; }, $filtrare);
    $sql = "SELECT id, nume, pret, discount, imagine FROM produse WHERE " . implode(" OR ", $conditii) . " LIMIT 3";
} else {
    $sql = "SELECT id, nume, pret, discount, imagine FROM produse ORDER BY RAND() LIMIT 2";
}

$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
    $contextExtra = "DATE REALE DIN BAZĂ (NU LE MODIFICA):\n";
    while($row = $res->fetch_assoc()) {
        $pretFinal = $row['pret'] - ($row['pret'] * ($row['discount'] / 100));
        // Formatăm datele ca AI-ul să vadă legătura directă între ID și Produs
        $contextExtra .= "[PRODUS] Nume: {$row['nume']} | Pret: " . number_format($pretFinal, 2) . " LEI | Imagine: {$row['imagine']} | URL: detalii_produs.php?id={$row['id']}\n";
    }
    $res->free();
}

// --- 3. CONFIGURARE LLAMA 3 (SYSTEM PROMPT) ---
$url = 'http://localhost:11434/api/chat';

$systemPrompt = "Ești PrimaBot. Sarcina ta este să ajuți utilizatorul folosind DOAR datele din CONTEXT.
Dacă un utilizator întreabă de un produs, prezintă-l și adaugă cardul HTML de mai jos.

REGULĂ LINK: Folosește URL-ul exact din CONTEXT pentru tag-ul <a>.

FORMAT CARD (HTML):
<div class='ai-preview-card' style='border:1px solid #ddd; padding:15px; border-radius:10px; margin:10px 0; text-align:center; background:#fff;'>
    <img src='URL_IMAGINE' style='width:100%; max-height:120px; object-fit:cover; border-radius:8px;'>
    <h4 style='margin:10px 0;'>NUME_PRODUS</h4>
    <b style='color:#76bc21; display:block; margin-bottom:10px;'>PRET LEI</b>
    <a href='URL_DIN_CONTEXT' style='display:inline-block; background:#2d5a27; color:#fff; padding:8px 15px; text-decoration:none; border-radius:5px; font-weight:bold;'>Vezi Detalii Produs</a>
</div>

CONTEXT ACTUAL:
" . $contextExtra;

// Construim array-ul de mesaje incluzând istoricul (ultimele 2 pentru precizie)
$messages = [['role' => 'system', 'content' => $systemPrompt]];
$historyLimited = array_slice($history, -2);
foreach ($historyLimited as $chat) {
    $role = ($chat['role'] === 'bot') ? 'assistant' : 'user';
    $messages[] = ['role' => $role, 'content' => strip_tags($chat['text'])];
}
$messages[] = ['role' => 'user', 'content' => $userMessage];

// --- 4. EXECUȚIE OLLAMA ---
$data = [
    'model' => 'llama3',
    'messages' => $messages,
    'stream' => false,
    'options' => ['temperature' => 0.0] // 0.0 pentru a elimina confuziile
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 90);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// --- 5. RĂSPUNS ---
if ($httpCode == 200 && $response) {
    $responseData = json_decode($response, true);
    $reply = $responseData['message']['content'] ?? "";
    $reply = str_replace(['```html', '```'], '', $reply);
    echo json_encode(['reply' => $reply]);
} else {
    echo json_encode(['reply' => "Sistemul întâmpină dificultăți. Reîncercați!"]);
}
?>