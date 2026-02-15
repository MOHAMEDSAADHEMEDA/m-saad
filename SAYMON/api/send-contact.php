<?php
// معالج رسائل نموذج التواصل
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// بيانات المالك
$owner_email = 'www.mohamed12.link@gmail.com';
$owner_phone = '01019044529';

// التحقق من أن الطلب POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صحيحة']);
    exit;
}

// الحصول على البيانات من الطلب
$data = json_decode(file_get_contents('php://input'), true);

// التحقق من البيانات
$name = isset($data['name']) ? trim($data['name']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';
$phone = isset($data['phone']) ? trim($data['phone']) : '';
$subject = isset($data['subject']) ? trim($data['subject']) : '';
$message = isset($data['message']) ? trim($data['message']) : '';

// التحقق من الحقول المطلوبة
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'يرجى ملء جميع الحقول المطلوبة']);
    exit;
}

// التحقق من صحة البريد الإلكتروني
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'البريد الإلكتروني غير صحيح']);
    exit;
}

// حفظ الرسالة في قاعدة بيانات JSON
$contacts_log = '../data/contacts.json';
if (!file_exists('../data')) {
    mkdir('../data', 0755, true);
}

$contact_record = [
    'id' => uniqid('msg_'),
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message,
    'status' => 'new',
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
];

// قراءة السجلات السابقة
$contacts = [];
if (file_exists($contacts_log)) {
    $json_content = file_get_contents($contacts_log);
    $contacts = json_decode($json_content, true) ?? [];
}

// إضافة السجل الجديد في البداية
array_unshift($contacts, $contact_record);

// حفظ السجلات
if (!file_put_contents($contacts_log, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'فشل حفظ الرسالة']);
    exit;
}

// محاولة إرسال بريد إلكتروني (إن أمكن)
$email_message = "
السلام عليكم،

تم استقبال رسالة جديدة من نموذج التواصل:

الاسم: $name
البريد: $email
الهاتف: $phone
الموضوع: $subject

الرسالة:
$message

---
تم الإرسال في: " . date('Y-m-d H:i:s') . "
رقم المرجعية: " . $contact_record['id'] . "
";

// إرسال البريد (قد لا يعمل إذا لم يكن SMTP مُعداً)
$to = $owner_email;
$subject_email = '📨 رسالة جديدة من نموذج التواصل - ' . $subject;
$headers = "From: " . $email . "\r\nReply-To: " . $email . "\r\nContent-Type: text/plain; charset=UTF-8";
@mail($to, $subject_email, $email_message, $headers);

// الرد بنجاح
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => '✅ تم استقبال رسالتك بنجاح! سيتم الرد عليك من خلال البريد الإلكتروني أو الهاتف في أقرب وقت.',
    'reference_id' => $contact_record['id']
]);
exit;
?>
        break;
    default:
        $subject_prefix = '📧 رسالة';
}

// إنشاء محتوى البريد الإلكتروني
$email_subject = $subject_prefix . ' من منصة التواصل - ' . $subject;

$email_body = "
<!DOCTYPE html>
<html dir='rtl' lang='ar'>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: 'Arial', sans-serif; direction: rtl; }
        .container { max-width: 600px; margin: 0 auto; background: #f5f5f5; padding: 20px; border-radius: 10px; }
        .header { background: #1e3c72; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: white; padding: 20px; }
        .field { margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .label { color: #1e3c72; font-weight: bold; font-size: 14px; }
        .value { color: #333; font-size: 15px; margin-top: 5px; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
        .urgent { background: #fff3cd; padding: 10px; border-right: 4px solid #ffc107; margin: 10px 0; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>📨 رسالة جديدة من نموذج التواصل</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <div class='label'>👤 الاسم:</div>
                <div class='value'>" . htmlspecialchars($name) . "</div>
            </div>
            
            <div class='field'>
                <div class='label'>📧 البريد الإلكتروني:</div>
                <div class='value'><a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></div>
            </div>
            
            " . (!empty($phone) ? "
            <div class='field'>
                <div class='label'>📱 رقم الهاتف:</div>
                <div class='value'><a href='tel:" . htmlspecialchars($phone) . "'>" . htmlspecialchars($phone) . "</a></div>
            </div>
            " : "") . "
            
            <div class='field'>
                <div class='label'>🏷️ الموضوع:</div>
                <div class='value'>" . htmlspecialchars($subject) . "</div>
            </div>
            
            <div class='field' style='border-bottom: none;'>
                <div class='label'>💬 الرسالة:</div>
                <div class='value' style='white-space: pre-wrap; line-height: 1.6;'>" . htmlspecialchars($message) . "</div>
            </div>
            
            " . (!empty($phone) ? "
            <div style='background: #d4edda; border-right: 4px solid #28a745; padding: 10px; margin: 20px 0; border-radius: 5px;'>
                <p style='color: #28a745; margin: 0;'><strong>✅ يمكنك الرد عبر WhatsApp:</strong></p>
                <p style='margin: 10px 0 0 0;'><a href='https://wa.me/" . preg_replace('/[^0-9+]/', '', $phone) . "?text=مرحباً " . urlencode($name) . "، شكراً على رسالتك' style='color: #25d366; text-decoration: none; font-weight: bold;'>💬 افتح محادثة WhatsApp</a></p>
            </div>
            " : "")
            
            <div class='footer'>
                <p>تم الإرسال من منصة الأثاث والديكور الفاخرة</p>
                <p>التاريخ: " . date('Y-m-d H:i:s') . "</p>
            </div>
        </div>
    </div>
</body>
</html>
";

// إعداد الرؤوس للبريد الإلكتروني
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "Content-Transfer-Encoding: 8bit\r\n";
$headers .= "From: " . htmlspecialchars($email) . "\r\n";
$headers .= "Reply-To: " . htmlspecialchars($email) . "\r\n";

// حفظ الرسالة في قاعدة بيانات أو ملف (اختياري)
$contacts_log = 'data/contacts.json';
if (!file_exists('data')) {
    mkdir('data', 0755, true);
}

$contact_record = [
    'id' => uniqid(),
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message,
    'status' => 'received'
];

// قراءة السجلات السابقة
$contacts = [];
if (file_exists($contacts_log)) {
    $contacts = json_decode(file_get_contents($contacts_log), true) ?? [];
}

// إضافة السجل الجديد
$contacts[] = $contact_record;

// حفظ السجلات
if (!file_put_contents($contacts_log, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    // عدم مقاطعة العملية إذا فشل الحفظ
    error_log('فشل حفظ الرسالة في قاعدة البيانات');
}

// محاولة إرسال البريد
$email_sent = false;
if (mail($owner_email, $email_subject, $email_body, $headers)) {
    $email_sent = true;
}

// الرد للعميل برسالة تأكيد
$confirmation_subject = 'تم استقبال رسالتك - منصة الأثاث والديكور';
$confirmation_body = "
<!DOCTYPE html>
<html dir='rtl' lang='ar'>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: 'Arial', sans-serif; direction: rtl; }
        .container { max-width: 600px; margin: 0 auto; background: #f5f5f5; padding: 20px; }
        .header { background: #27ae60; color: white; padding: 20px; text-align: center; border-radius: 10px; }
        .content { background: white; padding: 20px; margin-top: 10px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>✅ شكراً لك!</h2>
        </div>
        <div class='content'>
            <p>السلام عليكم ورحمة الله وبركاته يا " . htmlspecialchars($name) . "،</p>
            <p>نشكرك على تواصلك معنا. تم استقبال رسالتك بنجاح رقم (<strong>" . $contact_record['id'] . "</strong>).</p>
            <p>سيقوم فريقنا بمراجعة الرسالة والرد عليك في أقرب وقت ممكن على البريد الإلكتروني: <strong>" . htmlspecialchars($email) . "</strong></p>
            <hr>
            <div style='background: #e7f5ff; padding: 15px; border-radius: 5px; margin: 15px 0;'>
                <p style='margin-top: 0;'><strong>📞 طرق التواصل معنا:</strong></p>
                <p style='margin: 10px 0;'>
                    <strong style='color: #0066cc;'>1. 📱 WhatsApp:</strong><br>
                    <a href='https://wa.me/201019044529?text=مرحباً، لدي استفسار برقم: " . $contact_record['id'] . "' style='color: #25d366; text-decoration: none; font-weight: bold;'>اضغط هنا للتواصل عبر WhatsApp</a>
                </p>
                <p style='margin: 10px 0;'>
                    <strong style='color: #0066cc;'>2. ☎️ الهاتف:</strong><br>
                    <a href='tel:01019044529' style='color: #333; text-decoration: none;'>01019044529</a>
                </p>
                <p style='margin: 10px 0;'>
                    <strong style='color: #0066cc;'>3. 📧 البريد الإلكتروني:</strong><br>
                    <a href='mailto:www.mohamed12.link@gmail.com' style='color: #333; text-decoration: none;'>www.mohamed12.link@gmail.com</a>
                </p>
            </div>
            <p><strong>ساعات العمل:</strong> من الساعة 9 صباحاً حتى 12 مساءً - جميع أيام الأسبوع</p>
            <p style='color: #666; font-size: 12px; margin-top: 20px;'>منصة الأثاث والديكور الفاخرة © 2026</p>
        </div>
    </div>
</body>
</html>
";

$confirmation_headers = "MIME-Version: 1.0\r\n";
$confirmation_headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$confirmation_headers .= "From: " . $owner_email . "\r\n";

mail($email, $confirmation_subject, $confirmation_body, $confirmation_headers);

// الرد بنجاح
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.',
    'reference_id' => $contact_record['id'],
    'email_sent' => $email_sent
]);
exit;
?>
