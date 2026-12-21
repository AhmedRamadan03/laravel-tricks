# 02 — OOP في PHP

الحلقة دي مش كورس OOP من الكتب: دي الـ OOP اللي لارافيل مبني عليها فعلاً. كل مفهوم هنا
موجود عشان تشوفه في لارافيل بعد كده وانت فاهم هو ليه موجود. كل اللي في الحلقة بيتنفذ
فعلاً، وكل ملف موجود هنا وبيتشغل بأمر واحد.

| البند | القيمة |
|---|---|
| المشاهد | 51 |
| كلمات الصوت | 1656 |
| المدة المتوقعة | ~12:05 كلام، ~12:50 فيديو |
| الصوت | `render/vo-scenes.txt` — سطر لكل مشهد |
| ملفات الصوت | `render/wav/scene-01.wav` … `scene-51.wav` |

## الترتيب

1. **ليه OOP وأول class** (s01–s05): المشكلة اللي الكلاس بيحلها، وأول كلاس مع `new`.
2. **الـ constructor والوصول** (s06–s10): `__construct`، و`public`/`private`، وgetters.
3. **static وconst والوراثة** (s11–s14): `self::`، وثوابت الكلاس، و`extends`.
4. **abstract وinterface** (s15–s17): العقد اللي الكلاس بيلتزم بيه.
5. **trait وenum** (s18–s20): كود مشترك بين كلاسات، وقيم محدودة بأنواعها.
6. **magic methods وtype hints** (s21–s23): `__toString` و`__get`، وأنواع في الباراميترات والرجوع.
7. **composition** (s24–s25): إن الكلاس يمتلك كلاس تاني بدل ما يورث منه.
8. **namespace وexceptions** (s26–s28): تقسيم الكود، و`throw`/`catch` بأنواع الأخطاء.
9. **value object وrepository** (s29–s31): كلاس بيمثل قيمة، وكلاس بيعزل الوصول للبيانات،
   ومثال صغير بيجمع كله في ملف واحد.
10. **القفلة** (s32–s37): أهم اللي خدناه، والأخطاء اللي بتتكرر، وتشيك ليست للارافيل.

## الكود

كل ملف في الحلقة موجود هنا. شغّله بأمر واحد من الفولدر ده:

```bash
php 01-class.php
```

| الملف | بيعرض إيه |
|---|---|
| `01-class.php` | أول كلاس: خصائص ودوال، و`new` |
| `02-constructor.php` | `__construct` والقيم الافتراضية |
| `03-visibility.php` | `public` و`protected` و`private` |
| `04-getters.php` | خصائص مقفولة وgetters بتقراها |
| `05-static.php` | خصائص ودوال `static` و`self::` |
| `06-constants.php` | ثوابت الكلاس و`::` |
| `07-inheritance.php` | `extends` و`parent::` وإعادة التعريف |
| `08-abstract.php` | كلاس `abstract` وطرق لازم تتطبق |
| `09-interface.php` | `interface` وكلاس بيطبق أكتر من واحد |
| `10-trait.php` | `trait` وكود مشترك بين كلاسات |
| `11-enum.php` | `enum` بقيم وطرق |
| `12-magic.php` | `__toString` و`__get` و`__call` |
| `13-type-hints.php` | أنواع الباراميترات والرجوع و`?type` |
| `14-composition.php` | كلاس جوه كلاس بدل الوراثة |
| `15-namespace.php` | `namespace` و`use` |
| `16-exceptions.php` | `throw` و`try`/`catch` وكلاس استثناء خاص |
| `17-value-object.php` | value object بيحمي القيمة من الأول |
| `18-repository.php` | repository بيعزل التخزين عن الباقي |
| `19-mini-example.php` | مثال واحد صغير بيجمع enum + interface + composition |

كل ملف مستقل وبيشتغل لوحده. المتطلبات: PHP 8.3 أو أحدث.
