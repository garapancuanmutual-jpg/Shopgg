<?php
header('Content-Type: application/json');

// ================= KONFIGURASI =================
$apiKey = 'RA_59a60441f67167bd14151a4eff292528'; // API Key RichApps (jangan diedit)
// ===============================================

$method = $_SERVER['REQUEST_METHOD'];

// Endpoint untuk membuat pembayaran (POST)
if ($method === 'POST' && isset($_GET['action']) && $_GET['action'] === 'create') {
    $url = 'https://payinaja.web.id/api/v1/create_payment.php';
    $input = file_get_contents('php://input');

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $input);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'X-API-KEY: ' . $apiKey,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Curl error: ' . $error]);
        exit;
    }

    http_response_code($httpCode);
    echo $response;
    exit;
}

// Endpoint untuk cek status pembayaran (GET)
if ($method === 'GET' && isset($_GET['action']) && $_GET['action'] === 'status') {
    $trx_id = $_GET['trx_id'] ?? '';
    if (!$trx_id) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Missing trx_id']);
        exit;
    }

    $url = 'https://payinaja.web.id/api/v1/get_status.php?trx_id=' . urlencode($trx_id);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'X-API-KEY: ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Curl error: ' . $error]);
        exit;
    }

    http_response_code($httpCode);
    echo $response;
    exit;
}

// Jika action tidak dikenali
http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Invalid endpoint']);