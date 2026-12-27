# Assignment #1 (الواجب الأول) - متجر التقنية

الواجب العملي الأول – مساق برمجة صفحات الخادم (DWEB 1337)

- **اسم الطالب:** فادي جمال فرحان الفليت
- **الرقم الجامعي:** 120252694

## فكرة المشروع
موقع بسيط باستخدام إطار العمل Laravel لمتجر تقني يعرض المنتجات وتفاصيلها من مصفوفة داخل الـ Controller بدون قاعدة بيانات، مع قالب موحد باستخدام Bootstrap 5 (RTL).

## صفحات المشروع
- `/` : الصفحة الرئيسية
- `/products` : عرض جميع المنتجات
- `/products/{id}` : عرض تفاصيل منتج محدد (مع `abort(404)` إذا لم يكن موجوداً)
- `/products/category/{name}` : فلترة المنتجات حسب التصنيف (`audio`, `smart`, `accessories`)
- `/about` : من نحن
- `/contact` : تواصل معنا
- `/faq` : الأسئلة الشائعة (`Route::view`)
- `/admin/dashboard` و `/admin/products` : صفحات الإدارة
- صفحة `404` مخصصة عبر `Route::fallback`

## طريقة التشغيل بعد تنزيل المشروع
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```
ثم افتح المتصفح على `http://127.0.0.1:8000`.
