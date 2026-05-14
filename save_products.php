<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// =============================================
// ENDRE DETTE PASSORDET TIL NOE STERKT!
$ADMIN_PASSWORD = 'Sertoni2026!';
// =============================================

$PRODUCTS_FILE = __DIR__ . '/products.json';
$action = $_REQUEST['action'] ?? '';

if ($action === 'login') {
    if (($_POST['password'] ?? '') === $ADMIN_PASSWORD) {
        $_SESSION['admin'] = true;
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

if ($action === 'logout') {
    $_SESSION['admin'] = false;
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'check') {
    echo json_encode(['loggedIn' => !empty($_SESSION['admin'])]);
    exit;
}

if ($action === 'get') {
    echo file_exists($PRODUCTS_FILE) ? file_get_contents($PRODUCTS_FILE) : json_encode(['products' => []]);
    exit;
}

if ($action === 'save') {
    if (empty($_SESSION['admin'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Ikke innlogget']);
        exit;
    }
    $data = json_decode(file_get_contents('php://input'), true);
    if ($data && isset($data['products'])) {
        file_put_contents($PRODUCTS_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

// GET RABATT
if ($action === 'getRabatt') {
    $file = __DIR__ . '/rabatt.json';
    echo file_exists($file) ? file_get_contents($file) : json_encode(['koder' => []]);
    exit;
}

// SAVE RABATT
if ($action === 'saveRabatt') {
    if (empty($_SESSION['admin'])) {
        http_response_code(401);
        echo json_encode(['success' => false]);
        exit;
    }
    $data = json_decode(file_get_contents('php://input'), true);
    if ($data && isset($data['koder'])) {
        file_put_contents(__DIR__ . '/rabatt.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

// VALIDATE RABATT (kalles fra nettsiden)
if ($action === 'validateRabatt') {
    $file = __DIR__ . '/rabatt.json';
    if (!file_exists($file)) { echo json_encode(['success' => false, 'melding' => 'Ugyldig kode']); exit; }
    
    $data = json_decode(file_get_contents($file), true);
    $kode = strtoupper($_POST['kode'] ?? '');
    $kurv = floatval($_POST['kurv'] ?? 0);
    $produktId = intval($_POST['produktId'] ?? 0);
    
    $funnet = null;
    foreach ($data['koder'] as $k) {
        if ($k['kode'] === $kode) { $funnet = $k; break; }
    }
    
    if (!$funnet) { echo json_encode(['success' => false, 'melding' => 'Ugyldig kode']); exit; }
    
    // Sjekk utløpsdato
    if (!empty($funnet['utlop']) && new DateTime($funnet['utlop']) < new DateTime()) {
        echo json_encode(['success' => false, 'melding' => 'Koden har utløpt']); exit;
    }
    
    // Sjekk maks bruk
    if ($funnet['maksbruk'] > 0 && ($funnet['antallBrukt'] ?? 0) >= $funnet['maksbruk']) {
        echo json_encode(['success' => false, 'melding' => 'Koden er ikke lenger gyldig']); exit;
    }
    
    // Sjekk min handlekurv
    if ($funnet['minKurv'] > 0 && $kurv < $funnet['minKurv']) {
        echo json_encode(['success' => false, 'melding' => 'Handlekurven må være minst ' . $funnet['minKurv'] . ' KR']); exit;
    }
    
    // Sjekk produkt
    if (!empty($funnet['produkter']) && $produktId > 0 && !in_array($produktId, $funnet['produkter'])) {
        echo json_encode(['success' => false, 'melding' => 'Koden gjelder ikke for dette produktet']); exit;
    }
    
    echo json_encode(['success' => true, 'type' => $funnet['type'], 'verdi' => $funnet['verdi'], 'melding' => 'Kode godkjent!']);
    exit;
}

// BRUK RABATT (trekk fra antall brukt)
if ($action === 'brukRabatt') {
    $file = __DIR__ . '/rabatt.json';
    if (!file_exists($file)) { echo json_encode(['success' => false]); exit; }
    $data = json_decode(file_get_contents($file), true);
    $kode = strtoupper($_POST['kode'] ?? '');
    foreach ($data['koder'] as &$k) {
        if ($k['kode'] === $kode) {
            $k['antallBrukt'] = ($k['antallBrukt'] ?? 0) + 1;
            break;
        }
    }
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Ukjent handling']);
?>