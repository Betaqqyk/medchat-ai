<?php
// ==========================================
// MedChat AI - BMI Calculator API
// ==========================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['weight']) || !isset($input['height'])) {
    http_response_code(400);
    echo json_encode(['error' => 'กรุณาระบุน้ำหนัก (weight) และส่วนสูง (height)']);
    exit;
}

$weight = floatval($input['weight']); // kg
$height = floatval($input['height']); // cm
$age = isset($input['age']) ? intval($input['age']) : null;
$gender = isset($input['gender']) ? $input['gender'] : null;

if ($weight <= 0 || $height <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'น้ำหนักและส่วนสูงต้องมากกว่า 0']);
    exit;
}

$heightM = $height / 100;
$bmi = $weight / ($heightM * $heightM);
$bmi = round($bmi, 1);

// BMI Categories (Asian standards)
$category = '';
$color = '';
$advice = '';
$riskLevel = '';

if ($bmi < 18.5) {
    $category = 'น้ำหนักต่ำกว่าเกณฑ์';
    $color = '#3b82f6';
    $riskLevel = 'ต่ำ';
    $advice = 'คุณมีน้ำหนักต่ำกว่าเกณฑ์ ควรเพิ่มปริมาณอาหารที่มีคุณค่าทางโภชนาการ เน้นโปรตีน คาร์โบไฮเดรตเชิงซ้อน และไขมันดี ออกกำลังกายแบบเสริมสร้างกล้ามเนื้อ';
} elseif ($bmi < 23) {
    $category = 'น้ำหนักปกติ';
    $color = '#10b981';
    $riskLevel = 'ปกติ';
    $advice = 'น้ำหนักของคุณอยู่ในเกณฑ์ปกติ! รักษาสุขภาพดีต่อไปด้วยการทานอาหารที่สมดุลและออกกำลังกายสม่ำเสมอ';
} elseif ($bmi < 25) {
    $category = 'น้ำหนักเกิน';
    $color = '#f59e0b';
    $riskLevel = 'ปานกลาง';
    $advice = 'คุณมีน้ำหนักเกินเล็กน้อย ควรควบคุมอาหาร ลดของหวาน ของมัน และเพิ่มการออกกำลังกายอย่างน้อยวันละ 30 นาที';
} elseif ($bmi < 30) {
    $category = 'อ้วนระดับ 1';
    $color = '#f97316';
    $riskLevel = 'สูง';
    $advice = 'คุณอยู่ในเกณฑ์อ้วน มีความเสี่ยงต่อโรคเบาหวาน ความดันโลหิตสูง และโรคหัวใจ ควรปรึกษาแพทย์เพื่อวางแผนลดน้ำหนักอย่างเหมาะสม';
} else {
    $category = 'อ้วนระดับ 2';
    $color = '#ef4444';
    $riskLevel = 'สูงมาก';
    $advice = 'คุณอยู่ในเกณฑ์อ้วนมาก มีความเสี่ยงสูงต่อโรคร้ายแรงหลายชนิด ควรพบแพทย์เพื่อรับคำปรึกษาและวางแผนการรักษาโดยเร็ว';
}

// Calculate ideal weight range
$idealWeightMin = round(18.5 * $heightM * $heightM, 1);
$idealWeightMax = round(22.9 * $heightM * $heightM, 1);

// Calculate calories needed (Harris-Benedict)
$bmr = null;
if ($age && $gender) {
    if ($gender === 'male') {
        $bmr = 88.362 + (13.397 * $weight) + (4.799 * $height) - (5.677 * $age);
    } else {
        $bmr = 447.593 + (9.247 * $weight) + (3.098 * $height) - (4.330 * $age);
    }
    $bmr = round($bmr);
}

echo json_encode([
    'success' => true,
    'bmi' => $bmi,
    'category' => $category,
    'color' => $color,
    'riskLevel' => $riskLevel,
    'advice' => $advice,
    'idealWeight' => [
        'min' => $idealWeightMin,
        'max' => $idealWeightMax
    ],
    'bmr' => $bmr
]);
