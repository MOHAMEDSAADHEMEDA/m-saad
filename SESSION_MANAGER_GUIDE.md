# 🔗 دليل استخدام Session Manager

## 📋 ما هو Session Manager?

`session-manager.js` هو ملف JavaScript يقوم بـ:
- ✅ التحقق التلقائي من حالة تسجيل الدخول
- ✅ تحديث الواجهة بناءً على حالة المستخدم
- ✅ إدارة أزرار الدخول والخروج
- ✅ التحكم بإظهار/إخفاء الأزرار الإدارية

---

## 🚀 كيفية الاستخدام

### الخطوة 1: أضف الـ Script إلى index.html

في نهاية ملف `index.html` (قبل `</body>`):

```html
<!-- إدارة جلسات المستخدم -->
<script src="js/session-manager.js"></script>
```

### الخطوة 2: بس هذا!

سيتم تشغيل مدير الجلسات تلقائياً:
- ✓ التحقق من الجلسة عند تحميل الصفحة
- ✓ التحقق كل 30 ثانية
- ✓ تحديث الواجهة تلقائياً

---

## 🎯 الوظائف المتاحة

### 1. التحقق من الجلسة (Manually)
```javascript
// التحقق الآني من الجلسة
SessionManager.checkSession().then(isLoggedIn => {
    if (isLoggedIn) {
        console.log('مستخدم مسجل دخول');
    }
});
```

### 2. الحصول على معلومات المستخدم
```javascript
// الحصول على بيانات المستخدم الحالي
const user = SessionManager.getUser();
console.log(user.username); // "admin"
console.log(user.role);     // "admin"
```

### 3. التحقق من صلاحيات المستخدم
```javascript
// هل المستخدم مسجل دخول؟
if (SessionManager.isLoggedIn()) {
    console.log('مسجل دخول');
}

// هل هو مسؤول؟
if (SessionManager.isAdmin()) {
    console.log('لديه صلاحيات إدارية');
}
```

<!-- تم إزالة روابط فتح لوحة التحكم لأن المكون الإداري أُلغي من المشروع -->

### 5. تسجيل الخروج
```javascript
// تسجيل خروج المستخدم
SessionManager.logout();
// سيطلب تأكيد ثم يحذف الجلسة
```

---

## 🔄 Callbacks المتاحة

يمكنك تشغيل أكوادك الخاصة عند حدوث أحداث معينة:

### عند تسجيل دخول
```javascript
// أضف هذا في index.html قبل session-manager.js
window.onUserLoggedIn = function(user) {
    console.log('مستخدم مسجل:', user.username);
    // أضف كودك الخاص هنا
};
```

### عند تسجيل خروج
```javascript
// أضف هذا في index.html قبل session-manager.js
window.onUserLoggedOut = function() {
    console.log('المستخدم غير مسجل');
    // أضف كودك الخاص هنا
};
```

### مثال عملي
```html
<script>
// عند تسجيل دخول
window.onUserLoggedIn = function(user) {
    // غيّر لون الزر
    const btn = document.querySelector('[data-login-btn]');
    if (btn) btn.style.background = '#27ae60';
    
    // أظهر رسالة
    console.log('مرحباً ' + user.username);
};

// عند تسجيل خروج
window.onUserLoggedOut = function() {
    // غيّر لون الزر
    const btn = document.querySelector('[data-login-btn]');
    if (btn) btn.style.background = '#667eea';
};
</script>

<!-- ثم حمّل مدير الجلسات -->
<script src="js/session-manager.js"></script>
```

---

## 🎨 تحديث الواجهة التلقائي

### تحديث عنصر المستخدم

عند التسجيل، يتم تلقائياً تحديث العنصر:
```html
<!-- قبل: -->
<button onclick="window.location.href='login.html'">👤 دخول</button>

<!-- بعد: -->
<div>
  <span>👤 admin</span>
  <button onclick="SessionManager.logout()">خروج</button>
</div>
```

### تحديث أزرار التحكم

```javascript
// من تلقائي:
// ✓ عند دخول مسؤول: تفعيل الزر الإداري
// ✓ عند دخول عادي: تعطيل الزر الإداري
// ✓ عند خروج: تعطيل الزر الإداري
```

---

## 🔐 الميزات الأمنية

✅ **التحقق من الخادم:**
- لا تثق في بيانات العميل
- تتحقق من الجلسة من `/api/check-session.php`

✅ **التحقق المستمر:**
- كل 30 ثانية للتأكد من صحة الجلسة
- استكشاف الجلسات المنتهية تلقائياً

✅ **معالجة الأخطاء:**
- محاولة الاتصال بدون معلومات حساسة
- عدم كشف معلومات الخادم

---

## 📝 الموقع والملفات المطلوبة

```
SAYMON/
├── index.html                       ← أضف script
├── login.html                       ← موجود
├── js/
│   └── session-manager.js           ← الملف الجديد
└── api/
    ├── check-session.php            ← مطلوب
    ├── login.php                    ← موجود
    └── logout.php                   ← موجود
```

---

## 🧪 الاختبار

### اختبر في DOM Console
```javascript
// المتصفح > F12 > Console

// 1. تحقق من الحالة الحالية
SessionManager.isLoggedIn()  // false أولاً

// 2. بعد الدخول
SessionManager.isLoggedIn()  // true

// 3. احصل على البيانات
SessionManager.getUser()     // {id, username, role}

// 4. خروج
SessionManager.logout()
```

### اختبر التحديثات
```javascript
// شاهد تحديثات الواجهة في الوقت الفعلي
// 1. سجل دخول من login.html
// 2. افتح index.html
// 3. يجب أن تشاهد: "👤 admin" + زر خروج
// 4. اضغط خروج
// 5. يجب أن ترى: "👤 دخول" مجدداً
```

---

## ⚙️ المتغيرات المتاحة

```javascript
SessionManager.currentUser      // بيانات المستخدم {id, username, role, email}
SessionManager.apiUrl           // 'api/check-session.php'
SessionManager.isLoggedIn()     // true/false
SessionManager.isAdmin()        // true/false
```

---

## 🔧 التخصيص المتقدم

### تغيير الفاصل الزمني للتحقق
```javascript
// بدلاً من كل 30 ثانية:
// عدّل في session-manager.js السطر:
setInterval(() => this.checkSession(), 30000); // غيّر 30000 إلى عدد ثواني × 1000
```

### تخصيص رسائل الخروج
```javascript
// في session-manager.js ابحث عن:
if (!confirm('هل تريد تسجيل الخروج؟')) {

// غيّرها إلى رسالتك:
if (!confirm('هل أنت متأكد من الخروج؟')) {
```

### إضافة تأثيرات مرئية
```javascript
window.onUserLoggedIn = function(user) {
    // أضف animation
    const btn = document.querySelector('[data-login-btn]');
    btn.style.transition = 'all 0.3s';
    btn.style.transform = 'scale(1.1)';
    btn.style.background = '#27ae60';
};
```

---

## 🆘 حل المشاكل

### "Session Manager لم يتحمل"
```
✓ تأكد من وجود js/session-manager.js
✓ تحقق من path في <script src="">
✓ افتح console (F12 > Console) واشهد الأخطاء
```

### "الزر لا يتحدث"
```
✓ تأكد من وجود data-user-profile في HTML
✓ تأكد من وجود api/check-session.php
✓ شغّل checkSession يدويا في console
```

### "Callback لا يعمل"
```
✓ تأكد من تعريف window.onUserLoggedIn قبل script
✓ تأكد من الأقواس والفاصلات (syntax)
✓ التفت الكود في try/catch
```

---

## 📚 الملفات المرتبطة

- `api/check-session.php` - دالة التحقق من الجلسة
- `api/login.php` - إنشاء الجلسة
- `api/logout.php` - حذف الجلسة
- `login.html` - صفحة الدخول

---

**✅ الآن لديك نظام جلسات كامل وآلي!**

