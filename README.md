# Web 12

منصة عربية لدروس PHP وMySQL، مع أمثلة قابلة للتنزيل، واختبارات تدريبية تحفظ النتائج، ولوحة إدارة لإضافة حسابات الطلاب.

## التشغيل

يتطلب المشروع PHP 8.2 أو أحدث مع إضافة `pdo_mysql` وقاعدة MySQL 8. أنشئ قاعدة فارغة باسم `web12` وترميز `utf8mb4`، واضبط المتغيرات التالية في بيئة التشغيل:

```sh
export DB_DSN='mysql:host=127.0.0.1;dbname=web12;charset=utf8mb4'
export DB_USER='web12'
read -rsp 'Database password: ' DB_PASSWORD
export DB_PASSWORD
```

جهّز الجداول وحساب الأدمن من الطرفية. يحتاج حساب قاعدة البيانات المستخدم هنا إلى صلاحية إنشاء الجداول في هذه القاعدة.

```sh
read -rsp 'Administrator password: ' WEB12_ADMIN_PASSWORD
export WEB12_ADMIN_PASSWORD
php bin/setup.php admin 'مشرف Web 12'
unset WEB12_ADMIN_PASSWORD
```

كلمات المرور من 12 إلى 72 بايت. سجّل الدخول كأدمن، ثم افتح **حسابي ← إدارة الطلاب** لإضافة الطلاب وتسليمهم بيانات الدخول. إنشاء حساب أدمن يتم من الطرفية.

شغّل خادم التطوير عبر `php -S 127.0.0.1:3000 -t public`. عند الاستضافة اضبط مجلد الويب على `public/`، وشغّل HTTPS واضبط `WEB12_SECURE_COOKIE=1`. يحتاج اتصال التطبيق العادي إلى SELECT على users، وINSERT على users وattempts، وSELECT على attempts، وصلاحيات SELECT وINSERT وUPDATE وDELETE على login_limits.

محتوى الدروس والاختبارات موجود في `app/curriculum.php` لتعديله حسب المنهاج المعتمد.
