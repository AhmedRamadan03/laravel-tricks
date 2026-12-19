# عشر تركات في لارافيل — قبل وبعد

كود الأمثلة اللي في الفيديو، كل تركة في مجلد لوحدها: ملف `before.php` فيه الطريقة الشائعة، وملف
`after.php` فيه الطريقة الأحسن، وكل ملف فيه تعليقات بالعربي بتقول إيه المشكلة وإيه اللي اتحسّن.

القناة: [youtube.com/@laravelbelmasry](https://youtube.com/@laravelbelmasry)

## التركات

| # | التركة | المجلد | المشكلة اللي بتحلها |
|---|---|---|---|
| 1 | `withCount` | [`01-with-count`](01-with-count) | استعلام لكل صف عشان تعرف عدد العلاقة |
| 2 | `whereRelation` | [`02-where-relation`](02-where-relation) | فلترة في PHP بعد ما حمّلت الجدول كله |
| 3 | `select` | [`03-select-columns`](03-select-columns) | `select *` بيجيب أعمدة مش محتاجها |
| 4 | `updateOrCreate` | [`04-update-or-create`](04-update-or-create) | سؤال ثم كتابة، وسباق بين طلبين |
| 5 | `chunkById` | [`05-chunk-by-id`](05-chunk-by-id) | `all()` على جدول كبير = الذاكرة تخلص |
| 6 | `preventLazyLoading` | [`06-prevent-lazy-loading`](06-prevent-lazy-loading) | N+1 بيعدّي بصمت لحد ما الموقع يبطّأ |
| 7 | `FormRequest` | [`07-form-request`](07-form-request) | تحقق مكرر جوه الكنترولر |
| 8 | `apiResource` + Resource | [`08-api-resource`](08-api-resource) | الـ API بيرجّع أعمدة داخلية مش المفروض تتشوف |
| 9 | `Cache::remember` | [`09-cache-remember`](09-cache-remember) | نفس الاستعلامات في كل فتحة صفحة |
| 10 | `transaction` + `lockForUpdate` | [`10-transaction-lock`](10-transaction-lock) | فلوس بتتخصم مرتين أو بتضيع |

## إزاي تستخدم الأمثلة

الأمثلة مكتوبة على موديلات عامة (`Course`, `Student`, `Exam`, `Attendance`, `Payment`) عشان تبان
الفكرة. انقل الفكرة لمشروعك، مش الكود حرفيًا: أسماء الجداول والعلاقات عندك مختلفة.

`composer.json` موجود للتوضيح بس (إصدار PHP ولارافيل). المجلد مش مشروع كامل تشغّله، هو أمثلة.

## ملاحظات سريعة

- التركة 6: `Model::preventLazyLoading(! app()->isProduction());` تتحط في `AppServiceProvider::boot()`.
- التركة 9: أي كاش لازم يكون ليه مفتاح واضح ومدة، وتنساه (`Cache::forget`) لما البيانات تتغير.
- التركة 10: `lockForUpdate` محتاج `DB::transaction` حواليه، وإلا القفل يروح مع نهاية الاستعلام.

## الرخصة

MIT — استخدم اللي تحبه.
