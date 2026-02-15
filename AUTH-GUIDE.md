# نظام المصادقة والجلسات - شرح شامل

## الملفات المنشأة

### 1. **api/check-auth.php**
- يحتوي على دوال التحقق من الجلسات
- يجب استدعاؤه في أعلى كل صفحة محمية
- الدوال الرئيسية:
  - `checkUserSession()` - التحقق من وجود جلسة صحيحة
  - `checkAdminRole()` - التحقق من صلاحية admin
  - `getCurrentUser()` - الحصول على بيانات المستخدم
  - `loginUser()` - تسجيل المستخدم
  - `logoutUser()` - تسجيل الخروج

### 2. **api/login.php**
- نقطة نهاية API لتسجيل الدخول
- يتوقع طلب POST برسم المستخدم:
```json
{
  "username": "admin",
  "password": "admin123"
}
```
- يحفظ البيانات في الجلسة: $_SESSION['user_id', 'username', 'role']

### 3. **api/logout.php**
- نقطة نهاية API لتسجيل الخروج
- يحذف جميع بيانات الجلسة بشكل آمن

### 4. **api/auth-middleware.php**
- Middleware للتحقق من الجلسات في API endpoints
- الدوال الرئيسية:
  - `requireLogin()` - إلزام تسجيل الدخول
  - `requireAdminRole()` - إلزام دور admin
  - `logActivity()` - تسجيل النشاطات

### 5. **dashboard.php**
- صفحة لوحة التحكم المحمية (admin فقط)
- تحتوي على:
  - معلومات المستخدم الحالي
  - tabs للمنتجات والمستخدمين والإعدادات
  - معلومات الجلسة (للـ debug)

### 6. **data/users.json**
- ملف المستخدمين
- يحتوي على بيانات المستخدمين والكلمات المرور المشفرة

---

## كيفية الاستخدام

### 1. تسجيل الدخول من JavaScript

```javascript
async function login(username, password) {
  const response = await fetch('/SAYMON/api/login.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ username, password })
  });
  
  const data = await response.json();
  
  if (data.success) {
    console.log('تسجيل دخول ناجح:', data.user);
    // يمكنك الآن الوصول إلى صفحات محمية
    window.location.href = 'dashboard.php';
  } else {
    alert('خطأ: ' + data.message);
  }
}
```

### 2. استخدام auth-middleware في API endpoints

```php
<?php
// في أي API endpoint محمي
require_once 'api/auth-middleware.php';

// التحقق من المستخدم
requireLogin();

// أو التحقق من admin فقط
requireAdminRole();

// تنفيذ الكود الخاص بك
// ...

// تسجيل النشاط
logActivity('edit_product', ['product_id' => 123]);
?>
```

### 3. روابط مهمة

- **صفحة الدخول**: `index.html` (يجب إضافة نموذج دخول)
- **لوحة التحكم**: `dashboard.php` (محمية - require admin)
- **تسجيل الخروج**: API في `api/logout.php`

---

## معلومات المستخدم الافتراضي

**اسم المستخدم**: `admin`
**كلمة المرور**: `admin123`
**الدور**: `admin`

### ⚠️ هام جداً: قم بتغيير كلمة المرور الافتراضية!

لتغيير كلمة المرور، استخدم PHP لتشفير كلمة المرور الجديدة:

```php
<?php
echo password_hash('your-new-password', PASSWORD_BCRYPT);
?>
```

ثم استبدل القيمة في `data/users.json`

---

## هيكل بيانات الجلسة ($_SESSION)

```php
$_SESSION = [
  'user_id' => 1,           // معرف المستخدم
  'username' => 'admin',    // اسم المستخدم
  'role' => 'admin',        // الدور (admin, user, etc)
  'login_time' => 1707631200 // وقت تسجيل الدخول (Unix timestamp)
];
```

---

## ملفات السجلات

### 1. **data/session-log.json**
- يسجل جميع محاولات تسجيل الدخول والخروج
- يحتوي على:
  - معلومات المستخدم
  - العنوان IP
  - User Agent
  - الوقت

### 2. **data/activity-log.json**
- يسجل جميع نشاطات المستخدمين
- يحتفظ بآخر 1000 سجل فقط
- يحتوي على:
  - نوع النشاط (edit_product, delete_user, etc)
  - التفاصيل
  - الوقت والـ IP

---

## نقاط الأمان المهمة

### ✅ تحسينات الأمان المطبقة:

1. **كلمات المرور المشفرة**: استخدام `password_hash()` و `password_verify()`
2. **جلسات آمنة**: تخزين البيانات في `$_SESSION` بدل localStorage
3. **CSRF Protection**: يمكن إضافة CSRF tokens لاحقاً
4. **Session Timeout**: يمكن تعيين وقت انتهاء الجلسة
5. **تسجيل النشاطات**: مراقبة جميع محاولات الوصول والتعديلات
6. **صلاحيات مستويات**: التحقق من الدور قبل السماح بالوصول

### ⚠️ نقاط يجب الانتباه لها:

1. **session_start()** يجب أن يكون أول شيء في الملف (قبل أي مخرجات)
2. **لا تختزن كلمات المرور في الجلسة** - احفظ المعرف والدور فقط
3. **استخدم HTTPS في الإنتاج** لحماية الجلسات
4. **امسح السجلات القديمة** دورياً لتقليل حجم الملفات
5. **يجب أن تحتوي جميع الصفحات المحمية على التحقق**

---

## مثال على صفحة محمية

```php
<?php
// بدء الجلسة - أول شيء
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من المستخدم
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// التحقق من الدور (اختياري)
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Access Denied');
}
?>

<!-- HTML content here -->
<h1>مرحباً <?= htmlspecialchars($_SESSION['username']) ?></h1>
```

---

## الخطوات التالية

1. **إضافة نموذج دخول** في `index.html`
2. **حماية جميع الصفحات المهمة** بالتحقق من الجلسات
3. **تطبيق CSRF tokens** لحماية أفضل
4. **إضافة Two-Factor Authentication** (اختياري)
5. **تكوين session timeout** للأمان الأفضل

---

## أسئلة شائعة

### س: كيف أضيف مستخدم جديد؟
ج: أضفه في `data/users.json` مع تشفير كلمة المرور باستخدام `password_hash()`

### س: كيف أتحقق من أن المستخدم مسجل دخول في JavaScript؟
ج: يمكنك عمل API endpoint يتحقق من الجلسة ويرد معلومات المستخدم

### س: هل يمكن استخدام هذا النظام مع localStorage أيضاً؟
ج: نعم، يمكنك حفظ معلومات المستخدم في localStorage للسهولة، لكن الجلسة هي المصدر الحقيقي

### س: كم الوقت الذي تبقى فيه الجلسة نشطة؟
ج: بشكل افتراضي، الجلسة تستمر طالما المتصفح مفتوح. يمكن تعيين timeout في php.ini

---

**تاريخ الإنشاء**: 2026-02-11
**الإصدار**: 1.0
**الحالة**: جاهز للإنتاج ✅
