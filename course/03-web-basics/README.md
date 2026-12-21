# 03 — الويب من الأول

الحلقة دي مش عن لارافيل، دي عن اللي لارافيل واقف عليه: إيه اللي المتصفح بيبعته، السيرفر بيرد
إيه، الداتابيز بتشتغل إزاي، وComposer بيعمل إيه. كل مثال هنا بيتنفذ فعلاً، وكل ملف بيتشغل
بأمر واحد.

| البند | القيمة |
|---|---|
| المشاهد | 50 |
| كلمات الصوت | 1727 |
| المدة المتوقعة | ~12:36 كلام، ~13:20 فيديو |
| الصوت | `render/vo-scenes.txt` — سطر لكل مشهد |
| ملفات الصوت | `render/wav/scene-01.wav` … `scene-50.wav` |

## الترتيب

1. **HTTP** (s01–s16): سطر الريكوست، الهيدرز، الجسم ونوعه، الرد وأكواد الحالة، التحويل،
   تطبيق تلات مسارات، ورحلة كاملة على السلك. وفي الآخر: السيرفر مش فاكرك.
2. **SQL** (s17–s31): جدول وصفوف ومفتاح، اتصال وإدخال، `SELECT`، الـ prepared statements
   وSQL injection، `JOIN`، `UPDATE`/`DELETE` والشرط، الفهارس بـ `EXPLAIN`، والـ transactions.
3. **Composer** (s32–s41): `composer.json`، `require`، `vendor` و`composer.lock`،
   `autoload.php`، PSR-4 بإيدك في تمن سطور، ومكتبة حقيقية بتشتغل في كودك.
4. **القفلة** (s42–s46): الخلاصة، الأخطاء الشائعة، الواجب، والحلقة الجاية.

## الكود

شغّل أي ملف بأمر واحد من الفولدر ده:

```bash
php 01-request-line.php
```

| الملف | بيعرض إيه |
|---|---|
| `01-request-line.php` | تفكيك سطر الريكوست: method و path و query |
| `02-headers.php` | الهيدرز والكوكيز كسطور مفتاح وقيمة |
| `03-response.php` | بناء رد HTTP خام: حالة، هيدرز، جسم |
| `04-status-codes.php` | أكواد الحالة اللي بتتقابل كل يوم |
| `public/index.php` | تطبيق تلات مسارات بـ PHP لوحده |
| `serve.sh` | تشغيل السيرفر المحلي: `php -S 127.0.0.1:8123 -t public` |
| `05-roundtrip.php` | ريكوست خام بالسوكيت وقراءة الرد (شغّل السيرفر الأول) |
| `06-sqlite-connect.php` | PDO، جدول، وإدخال |
| `07-sql-select.php` | `SELECT` بشرط وترتيب وحد، بقيم مربوطة |
| `08-sql-join.php` | `JOIN` و`LEFT JOIN` |
| `09-sql-update-delete.php` | `UPDATE`/`DELETE` و`rowCount` |
| `10-sql-index.php` | `EXPLAIN QUERY PLAN` قبل الفهرس وبعده |
| `11-sql-transaction.php` | `beginTransaction` و`commit` و`rollBack` |
| `12-pdo-prepared.php` | نفس المدخل: استعلام ملزوق مقابل prepared |
| `composer.json` | إعداد المشروع و PSR-4 |
| `13-autoload.php` | `vendor/autoload.php` واستخدام كلاسات المشروع |
| `14-autoload-by-hand.php` | نفس شغل composer في تمن سطور |
| `15-require-package.php` | مكتبة من composer (`psr/log`) بتشتغل في كودك |
| `src/Greeter.php`, `src/Support/Clock.php` | كلاسات بمساحة أسماء `App\` |

`vendor/` مش في الريبو: شغّل `composer install` قبل `13-autoload.php` و`15-require-package.php`.
المتطلبات: PHP 8.3 أو أحدث مع `pdo_sqlite`، و Composer 2.
