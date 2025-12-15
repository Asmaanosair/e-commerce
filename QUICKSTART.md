# Quick Start Guide - E-Commerce Platform

## 🚀 للتشغيل السريع (بدون تطوير)

التطبيق **شغال الآن** لأن Laravel Herd شغال، لكن محتاج assets تظهر.

### Option 1: استخدام Built Assets (الأفضل)
التطبيق المبني موجود بالفعل في `public/build/`، فقط:

```bash
# 1. امسح browser cache
# اضغط Cmd+Shift+R في Chrome/Safari

# 2. أو افتح في private/incognito window
```

### Option 2: تشغيل Vite Dev Server (للتطوير)

```bash
# في terminal جديد:
npm run dev
```
ده هيشغل Vite dev server على `https://localhost:5173`

---

## ✅ الحلول السريعة

### الحل الأسرع (جرب ده الأول):

```bash
# 1. افتح terminal في مجلد المشروع
cd /Users/asmaanosair/code/e-commerce

# 2. شغل Vite dev server
npm run dev

# 3. في terminal تاني أو tab جديد، افتح المتصفح:
open https://e-commerce.test/admin/login
```

---

## 🔧 Commands المهمة

### تشغيل Development Server:
```bash
npm run dev
```
- يشغل Vite dev server مع HMR
- لازم يفضل شغال طول ما بتطور

### بناء Production Assets:
```bash
npm run build
```
- يبني assets للإنتاج
- الملفات تتحفظ في `public/build/`

### مسح الـ Caches:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## 🎯 الخطوات الكاملة للاستخدام

### 1. شغل Vite Dev Server:
```bash
cd /Users/asmaanosair/code/e-commerce
npm run dev
```

يجب أن تشوف رسالة زي دي:
```
VITE v7.2.7  ready in XXX ms

➜  Local:   https://localhost:5173/
➜  Network: use --host to expose
```

### 2. افتح المتصفح:
```bash
open https://e-commerce.test/admin/login
```

أو اكتب في المتصفح:
```
https://e-commerce.test/admin/login
```

### 3. سجل دخول:
```
Email: admin@ecommerce.com
Password: password
```

---

## ⚠️ مشاكل شائعة وحلولها

### المشكلة: الصفحة بيضاء/فاضية
**الحل:**
```bash
# 1. تأكد من أن Vite dev server شغال:
npm run dev

# 2. لو مش شغال، شغله وخلي التيرمينال مفتوح

# 3. لو لسه المشكلة موجودة، امسح browser cache:
# Chrome/Safari: Cmd+Shift+R
# أو افتح في incognito window
```

### المشكلة: Port 5173 مشغول
```bash
# اقتل العملية القديمة:
lsof -ti:5173 | xargs kill -9

# وشغل من جديد:
npm run dev
```

### المشكلة: Assets مش بتحمل
```bash
# 1. تأكد من أن الـ build موجود:
ls -la public/build/

# 2. لو مش موجود، ابني من جديد:
npm run build

# 3. امسح caches:
php artisan config:clear
php artisan cache:clear
```

---

## 📊 Status Checks

### تحقق من أن Herd شغال:
```bash
curl -I https://e-commerce.test
# يجب أن ترجع: HTTP/2 200
```

### تحقق من أن Vite شغال:
```bash
curl -I https://localhost:5173
# يجب أن ترجع: HTTP/1.1 200 OK
```

### تحقق من Assets:
```bash
ls -lah public/build/manifest.json
# يجب أن يظهر الملف
```

---

## 🎉 الخلاصة

**الطريقة الأسرع للتشغيل:**

في Terminal:
```bash
cd /Users/asmaanosair/code/e-commerce
npm run dev
```

خلي الـ terminal مفتوح، وفي browser جديد:
```
https://e-commerce.test/admin/login
```

**بيانات الدخول:**
- Email: `admin@ecommerce.com`
- Password: `password`

---

## 💡 ملاحظات مهمة

1. **Herd**: شغال تلقائياً، مش محتاج تشغله
2. **Vite Dev Server**: محتاج تشغله يدوياً بـ `npm run dev`
3. **Database**: SQLite، مش محتاج MySQL server
4. **Production**: استخدم `npm run build` وHerd هيخدم الملفات من `public/build/`

---

**آخر تحديث:** 15 ديسمبر 2025
