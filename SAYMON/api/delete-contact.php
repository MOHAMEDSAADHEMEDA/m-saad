<?php
// حذف رسالة من قائمة الرسائل
header('Content-Type: application/json');

$contacts_log = '../data/contacts.json';

if (!isset($_GET['index'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'رقم الرسالة غير محدد']);
    exit;
}

$index = intval($_GET['index']);

if (!file_exists($contacts_log)) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'لا توجد رسائل']);
    exit;
}

$contacts = json_decode(file_get_contents($contacts_log), true) ?? [];

if ($index < 0 || $index >= count($contacts)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'رقم الرسالة غير صحيح']);
    exit;
}

// حذف الرسالة
array_splice($contacts, $index, 1);

// حفظ التغييرات
if (file_put_contents($contacts_log, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'تم حذف الرسالة بنجاح']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'فشل حذف الرسالة']);
}
?>
