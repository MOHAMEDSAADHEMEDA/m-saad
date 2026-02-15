# ❓ أسئلة شائعة - FAQ

---

## 🚀 أسئلة الإعداد والبدء

### Q1: من أين ابدأ؟
**A:** 
```
1. افتح: START_HERE.md
2. أو اذهب مباشرة إلى: http://localhost/SAYMON/setup.php
3. أدخل كلمة مرور
4. اضغط "إعداد"
✓ تم!
```

### Q2: هل يمكن الإعداد اليدويّ بدون setup.php؟
**A:** نعم:
```
1. افتح generate-hash.php
2. انسخ الـ Hash
3. عدّل data/users.json يدويا
4. احفظ الملف
✓ تام!
```

### Q3: كيف أغيّر كلمة المرور الافتراضية؟
**A:** استخدم generate-hash.php:
```
1. افتح: http://localhost/SAYMON/generate-hash.php
2. أدخل كلمة المرور الجديدة
3. انسخ الـ Hash
4. عدّل data/users.json
5. احفظ
✓ جاهزة!
```

---

## 🔐 أسئلة المصادقة والأمان

### Q4: ما الفرق بين الـ Hash و كلمة المرور؟
**A:** 
```
كلمة المرور:
  └─ MySecurePassword123!
  └─ تستخدمها عند الدخول
  └─ لا تُحفظ في النظام

الـ Hash:
  └─ $2y$12$abcd...xyz
  └─ نتيجة تشفير الكلمة
  └─ يُحفظ في users.json
  └─ لا يمكن فك تشفيره
```

### Q5: كيف يعرف النظام أن كلمة المرور صحيحة؟
**A:** 
```
يستخدم password_verify():

1. المستخدم يدخل: MyPassword123
2. النظام يستدعي: password_verify(MyPassword123, $hash)
3. password_verify ترجع: true/false
4. إذا true = دخول صحيح
5. إذا false = كلمة خاطئة
```

### Q6: ماذا لو نسيت كلمة المرور؟
**A:** 
```
1. اذهب إلى generate-hash.php
2. توليد hash لكلمة جديدة
3. عدّل users.json
4. استخدم الكلمة الجديدة عند الدخول
```

### Q7: هل كلمات المرور آمنة؟
**A:** نعم لأن:
```
✓ BCRYPT مع cost 12 (أقوى تشفير)
✓ كل hash يحتوي على ملح عشوائي
✓ لا يمكن فك التشفير
✓ تسجيل محاولات الدخول
✓ حماية من brute force (يمكن إضافة لاحقاً)
```

---

## 👤 أسئلة إدارة المستخدمين

### Q8: كيف أضيف مستخدم جديد؟
**A:** عدّل data/users.json:
```json
{
  "id": 2,
  "username": "newuser",
  "password": "HASH_من_generate-hash.php",
  "role": "user",  // أو "admin"
  "created_at": "2024-02-11 10:00:00",
  "status": "active",
  "email": "new@example.com"
}
```

### Q9: ما الفرق بين الأدوار (Roles)؟
**A:** 
```
admin:
  ├─ وصول كامل لـ dashboard.php
  ├─ إدارة المنتجات
  ├─ إدارة المستخدمين
  └─ الإعدادات الكاملة

user:
  ├─ وصول محدود للبيانات
  ├─ عرض فقط (بدون تعديل)
  ├─ إدارة حسابه الشخصي
  └─ لا يستطيع عرض dashboard
```

### Q10: هل يمكن حذف مستخدم؟
**A:** اطلع على data/users.json:
```json
// غيّر status:
"status": "inactive"  // بدل "active"
// أو احذف المستخدم بالكامل من الـ Array
```

---

## 🛠️ أسئلة تقنية

### Q11: ما الفرق بين api/check-auth.php و api/check-session.php؟
**A:** 
```
check-auth.php:
  └─ دوال PHP مساعدة
  └─ تُستخدم داخل صفحات PHP
  └─ يحتاج require/include

check-session.php:
  └─ نقطة API عامة
  └─ استجابة JSON
  └─ آمنة للاستدعاء من JavaScript
  └─ تُستخدم مع fetch()
```

### Q12: كم مرة تُتحقق من الجلسة؟
**A:** 
```
1. عند تحميل الصفحة (مرة واحدة)
2. كل 30 ثانية (من session-manager.js)
3. عند فتح صفحة محمية
4. عند محاولة الدخول إلى api محمي
```

### Q13: هل تنتهي الجلسات تلقائياً؟
**A:** نعم:
```
المدة الافتراضية: 1440 ثانية (24 دقيقة)
المكان: php.ini
المتغير: session.gc_maxlifetime

يمكنك تغييره:
  ↓ في php.ini
  session.gc_maxlifetime = 3600  (ساعة)
```

### Q14: كيف أعرف من هو المستخدم الحالي؟
**A:** 
```javascript
// في JavaScript:
fetch('api/check-session.php')
  .then(r => r.json())
  .then(data => {
    console.log(data.user.username);  // "admin"
    console.log(data.user.role);      // "admin"
  });

// أو استخدم مباشرة:
SessionManager.getUser()  // {id, username, role, email}
```

---

## 🐛 أسئلة استكشاف الأخطاء

### Q15: "خطأ: لا يمكن إنشاء users.json"
**A:** 
```
السبب: لا توجد صلاحيات الكتابة في مجلد data/

الحل:
1. تحقق من وجود مجلد data/
2. إذا لم يكن موجود: أنشئه يدويا
3. تأكد من صلاحية الكتابة:
   chmod 755 data/  (على Linux)
4. جرّب setup.php مجدداً
```

### Q16: "Error: api/check-session.php not found"
**A:** 
```
السبب: الملف غير موجود أو مسار خاطئ

الحل:
1. تأكد من وجود الملف: SAYMON/api/check-session.php
2. تحقق من المسار في session-manager.js:
   apiUrl: 'api/check-session.php'
3. استخدم مسار كامل إن لزم:
   apiUrl: '/SAYMON/api/check-session.php'
```

### Q17: "Session is not persisting"
**A:** 
```
السبب 1: session_start() غير موجود
  الحل: تأكد من وجوده في بداية الملف
  <?php session_start(); ?>

السبب 2: Browser لا يقبل الكوكيز
  الحل: تفعيل الكوكيز في الإعدادات

السبب 3: Cache
  الحل: حمّل الصفحة بـ Ctrl+Shift+Delete
```

### Q18: "لا يمكن الدخول حتى مع البيانات الصحيحة"
**A:** 
```
تحقق من:
1. هل users.json موجود؟
2. هل البيانات في users.json صحيحة؟
3. هل الـ Hash محفوظ صحيح؟
   - استخدم generate-hash.php
   - انسخ الـ Hash الصحيح
4. هل api/login.php موجود؟
5. هل تستخدم نفس كلمة المرور (ليس الـ Hash)؟
```

### Q19: "Dashboard يعيد توجيه إلى login"
**A:** 
```
السبب: لا توجد جلسة صحيحة

الحل:
1. افتح login.html أولاً
2. ادخل البيانات الصحيحة
3. سيتم إنشاء جلسة
4. ثم افتح dashboard.php
5. لا تفتح dashboard مباشرة!
```

---

## 📱 أسئلة التوافقية

### Q20: هل يعمل على الهاتف؟
**A:** نعم:
```
✓ login.html متجاوب (responsive)
✓ dashboard.php متجاوب
✓ session-manager.js يعمل على المتصفح
✓ اختبره على الهاتف مباشرة

ملاحظة: استخدم localhost تحديد الآي بي
مثل: http://192.168.1.x/SAYMON/
```

### Q21: هل يعمل على المتصفحات القديمة؟
**A:** 
```
✓ HTML5 و CSS3: معظم المتصفحات
✗ fetch() API: تحتاج IE 11+
✗ JavaScript async/await: تحتاج ES2017

للمتصفحات القديمة جداً:
  استخدم jQuery + XMLHttpRequest
  (لكن لا ينصح به)
```

---

## 🔄 أسئلة التكامل

### Q22: كيف أربط index.html مع النظام الجديد؟
**A:** 
```
الخطوة 1: عدّل زر الدخول (line 76)
  من: window.location.href='login-register.html'
  إلى: window.location.href='login.html'

الخطوة 2: أضف session-manager.js (اختياري)
  <script src="js/session-manager.js"></script>

الخطوة 3: احفظ واختبر
  ✓ زر الدخول يوجهك إلى login.html
```

### Q23: هل أحتاج حذف login-register.html?
**A:** 
```
لا، لكن:
  ✓ يمكن الاحتفاظ بها للرجوع
  ✓ أو حذفها لتنظيف المشروع
  ✓ الاستخدام الجديد: login.html
```

### Q24: كيف أحمي صفحات أخرى مثل products?
**A:** 
```php
// في بداية أي ملف PHP محمي:

<?php
session_start();

// الطريقة 1: استخدام check-auth.php
require_once 'api/check-auth.php';
requireLogin();  // يتحقق من وجود جلسة
requireAdminRole();  // يتحقق من الدور

// بعدها الكود آمن
?>
```

---

## 💡 أسئلة التحسين

### Q25: كيف أضيف ميزات أمان إضافية؟
**A:** 
```
1. CSRF Tokens
   └─ حماية من requests مزيفة
   └─ أضف token في forms

2. Rate Limiting
   └─ منع brute force
   └─ عدد محاولات محدود في الدقيقة

3. Two-Factor Authentication
   └─ التحقق عبر email/SMS/authenticator app
   └─ أمان إضافي للحسابات المهمة

4. Password Reset
   └─ آلية لاستعادة الحساب

5. Logging متقدم
   └─ تسجيل كل محاولة وصول
   └─ تنبيهات للأنشطة المريبة
```

### Q26: هل يمكن إضافة قاعدة بيانات SQL؟
**A:** نعم:
```
البديل الحالي: JSON files
البديل المستقبلي: MySQL/PostgreSQL

خطوات الترقية:
1. إنشاء جداول: users, logs, activities
2. تعديل api/login.php
   └─ query من قاعدة البيانات بدل JSON
3. تعديل data storage
   └─ حفظ في DB بدل JSON files
4. الباقي يبقى نفسه!
```

---

## 📞 يحتاج المزيد من المساعدة؟

### ملفات التوثيق:
- **START_HERE.md** - للبدء
- **QUICK_START.md** - تعليمات سريعة
- **AUTH_GUIDE.md** - شرح كامل
- **SESSION_MANAGER_GUIDE.md** - الجلسات

### الملفات المرجعية:
- **FILES_INDEX.md** - فهرس المشروع
- **COMPLETE_SUMMARY.md** - ملخص شامل
- **INTEGRATION_GUIDE.md** - الربط مع الواجهات

---

## ✅ قائمة التحقق النهائية

قبل البدء، تأكد من:

- [ ] وجود مجلد SAYMON/
- [ ] وجود مجلد data/ و api/
- [ ] تثبيت PHP 7.0 أو أحدث
- [ ] تفعيل sessions في php.ini
- [ ] إمكانية الكتابة في مجلد data/
- [ ] وجود curl أو قدرة على استدعاء URLs

---

**🎯 إذا لم تجد إجابة السؤال، اقرأ الملفات الأخرى أو اختبر in console!**

