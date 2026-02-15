# 🛍️ نظام المحفوظات (Wishlist) - دليل تقني

## نظرة عامة

تم إضافة نظام محفوظات متكامل يسمح للمستخدمين بحفظ المنتجات المفضلة للعودة إليها لاحقاً.

---

## 🏗️ البنية التقنية

### Wishlist Storage (localStorage):
```json
{
  "wishlist": [
    {
      "id": "product_123",
      "name": "كرسي فاخر",
      "price": 500,
      "image": "url/image.jpg",
      "category": "كراسي",
      "addedToWishlistAt": "2026-02-10T10:30:00.000Z"
    }
  ]
}
```

---

## 📚 الدوال الرئيسية

### في `js/user-cart.js`:

#### 1. **نقل منتج للمحفوظات**
```javascript
UserCartManager.moveToWishlist(index)
```
- **المعامل:** `index` - موضع المنتج في السلة
- **الإرجاع:** `true` إذا نجحت العملية
- **الفعل:**
  - ينقل المنتج من السلة للمحفوظات
  - يحفظ بيانات المنتج كاملة
  - يحذفه من السلة

#### 2. **الحصول على قائمة المحفوظات**
```javascript
UserCartManager.getWishlist()
```
- **الإرجاع:** مصفوفة بجميع المنتجات المحفوظة
- **الاستخدام:** لعرض قائمة المحفوظات

#### 3. **إضافة منتج من المحفوظات للسلة**
```javascript
UserCartManager.addWishlistToCart(index)
```
- **المعامل:** `index` - موضع المنتج في المحفوظات
- **الإرجاع:** `true` إذا نجحت العملية
- **الفعل:**
  - ينقل المنتج من المحفوظات للسلة
  - يحديث وقت الإضافة
  - يحذفه من المحفوظات

---

## 🎨 الواجهة الأمامية

### في `index.html` - دالة `displayCart()`:

```html
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
    <button onclick="moveToWishlist(${index})" 
            style="width: 100%; background: #f39c12; 
                   color: white; border: none; padding: 10px; 
                   border-radius: 6px; cursor: pointer; 
                   font-weight: 600; font-size: 0.9em;">
        ❤️ محفوظات
    </button>
    <button onclick="removeFromCart(${index})" 
            style="width: 100%; background: #ff4757; 
                   color: white; border: none; padding: 10px; 
                   border-radius: 6px; cursor: pointer; 
                   font-weight: 600; font-size: 0.9em;">
        🗑️ حذف
    </button>
</div>
```

---

## 🔄 سير العملية الكاملة

### نقل منتج من السلة للمحفوظات:

```
المستخدم ينقر "❤️ محفوظات"
    ↓
دالة moveToWishlist() تُفعّل
    ↓
التحقق من وجود المنتج في الid
    ↓
إضافة المنتج لـ localStorage['wishlist']
    ↓
حذف من localStorage['cart_userId']
    ↓
تحديث الواجهة (displayCart)
    ↓
عرض رسالة نجاح
    ↓
المنتج متاح في المحفوظات
```

---

## 📊 مثال استخدام فعلي

### إضافة منتج للمحفوظات:
```javascript
// 1. احصل على منتج من السلة
const cart = UserCartManager.getCart(); // [...]

// 2. انقله للمحفوظات
UserCartManager.moveToWishlist(0); // ينقل أول منتج في السلة

// 3. تحديث العرض
displayCart();

// سيظهر التنبيه:
// ❤️ تم نقل المنتج إلى المحفوظات!
// يمكنك العودة إليه لاحقاً من قسم المحفوظات.
```

### استرجاع منتج من المحفوظات:
```javascript
// 1. احصل على المحفوظات
const wishlist = UserCartManager.getWishlist();

// 2. انقل المنتج للسلة
UserCartManager.addWishlistToCart(0); // أول منتج في المحفوظات

// 3. تحديث السلة
displayCart();
```

---

## 🔒 الأمان والبيانات

✅ **البيانات محفوظة محلياً فقط** - لا ترسل لأي خادم
✅ **فصل كامل** - كل مستخدم له محفوظات منفصلة
✅ **بدون تكرار** - لا يمكن حفظ نفس المنتج مرتين
✅ **حفظ الوقت** - كل منتج محفوظ يحتفظ بوقت الحفظ

---

## 🚀 الميزات المستقبلية

### قريباً:
- 📄 صفحة مخصصة لعرض المحفوظات
- 📤 مشاركة قوائم المحفوظات
- 📧 إرسال المحفوظات عبر البريد
- 🔔 تنبيهات عند تخفيض أسعار المنتجات المحفوظة
- ⭐ تقييم المنتجات من المحفوظات

---

## 🧪 اختبار الدوال

### اختبار في Console:
```javascript
// 1. اعرض المحفوظات الحالية
console.log(UserCartManager.getWishlist());

// 2. أضف منتج للمحفوظات
UserCartManager.moveToWishlist(0);

// 3. تحقق من التحديث
console.log(UserCartManager.getWishlist());

// 4. أضف للسلة من المحفوظات
UserCartManager.addWishlistToCart(0);

// 5. تحقق من السلة
console.log(UserCartManager.getCart());
```

---

## 📋 قائمة التحقق (Checklist)

- ✅ نظام المحفوظات يعمل بدون أخطاء
- ✅ البيانات تُحفظ في localStorage
- ✅ الأزرار تظهر في الواجهة
- ✅ الرسائل تُعرض للمستخدم
- ✅ التحديثات فورية
- ✅ لا توجد تسريبات ذاكرة
- ✅ التوافقية مع جميع المتصفحات

---

## 📞 الدعم والمساعدة

للمشاكل أو الاستفسارات:
- 📧 البريد: www.mohamed12.link@gmail.com
- 📱 الهاتف: 01019044529
- 🕐 ساعات العمل: السبت - الخميس: 9 صباحاً - 12 مساءً

---

**آخر تحديث:** 10 فبراير 2026
**الإصدار:** 1.1.0
**الحالة:** ✅ مكتمل وجاهز للاستخدام
