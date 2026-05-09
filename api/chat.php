<?php
// ==========================================
// MedChat AI - Chat API Endpoint (OpenAI Compatible)
// ==========================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['messages'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request body']);
    exit;
}

$messages = $input['messages'];

// Build OpenAI-compatible request
$apiMessages = [];

// System prompt first
$apiMessages[] = [
    'role' => 'system',
    'content' => MEDICAL_SYSTEM_PROMPT
];

// Then conversation messages
foreach ($messages as $msg) {
    $apiMessages[] = [
        'role' => $msg['role'], // 'user' or 'assistant'
        'content' => $msg['content']
    ];
}

$requestBody = [
    'model' => API_MODEL,
    'messages' => $apiMessages,
    'temperature' => 0.7,
    'max_tokens' => 4096,
];

$ch = curl_init(API_ENDPOINT);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . API_KEY,
    ],
    CURLOPT_POSTFIELDS => json_encode($requestBody),
    CURLOPT_TIMEOUT => 120,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    http_response_code(500);
    echo json_encode(['error' => 'Connection error: ' . $curlError]);
    exit;
}

$data = json_decode($response, true);

if ($httpCode !== 200) {
    $errorMsg = $data['error']['message'] ?? ($data['message'] ?? 'HTTP ' . $httpCode . ' | Raw: ' . substr($response, 0, 300));
    http_response_code(200); // Return 200 so frontend can read the error
    echo json_encode(['success' => false, 'error' => $errorMsg]);
    exit;
}

// Extract response text (OpenAI format)
$responseText = '';
if (isset($data['choices'][0]['message']['content'])) {
    $responseText = $data['choices'][0]['message']['content'];
}

if (empty($responseText)) {
    $responseText = 'ขออภัย ไม่สามารถประมวลผลคำตอบได้ กรุณาลองใหม่อีกครั้ง';
}

echo json_encode([
    'success' => true,
    'message' => $responseText
]);
