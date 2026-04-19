<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$dataFile = 'responses.json';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['answers'])) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صالحة']);
    exit;
}

// إضافة ختم زمني
$input['ip'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// قراءة الملف القديم
$existing = [];
if (file_exists($dataFile)) {
    $existing = json_decode(file_get_contents($dataFile), true);
    if (!is_array($existing)) $existing = [];
}

// إضافة الرد الجديد
$existing[] = $input;

// حفظ
if (file_put_contents($dataFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(['success' => true, 'message' => 'تم الحفظ']);
} else {
    echo json_encode(['success' => false, 'message' => 'خطأ في حفظ الملف']);
}
?>