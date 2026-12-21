# 01 — أساسيات PHP

الحلقة اللي قبل لارافيل. مش كورس PHP كامل، ولا قريب: أقل قدر من PHP هتحتاجه عشان تقرا
كود لارافيل وتكتب فيه من غير ما تقف عند كل سطر. كل اللي في الحلقة بيتنفذ فعلاً، وكل ملف
موجود هنا وبيتشغل بأمر واحد.

| البند | القيمة |
|---|---|
| المشاهد | 63 |
| كلمات الصوت | 1967 |
| المدة المتوقعة | ~15:00 كلام، ~15:55 فيديو |
| الصوت | `render/vo-scenes.txt` — سطر لكل مشهد |
| ملفات الصوت | `render/wav/scene-01.wav` … `scene-63.wav` |

## الترتيب

1. **المتغيرات والأنواع** (s01–s07): `$` في أول الاسم، والأنواع اللي هتشوفها كل يوم.
2. **المقارنة** (s08–s11): `==` بتحوّل النوع قبل المقارنة، والفرق بين `isset` و`empty`.
3. **المصفوفات** (s12–s17): أهم حاجة في PHP، مع دوال جاهزة بتوفر حلقات كاملة، وتفكيك المصفوفة.
4. **الشروط** (s18–s22): `if` و`match` و`??`.
5. **اللوبات** (s23–s25): `foreach` على المفاتيح والقيم، و`for` و`while` و`break` و`continue`.
6. **الدوال** (s26–s30): باراميترات ومخرج بأنواع، `named arguments`، `closure` و`use`،
   و`arrow function`، وفخ الـ scope.
7. **النصوص** (s31–s37): لصق وتداخل، `explode` و`implode` و`trim`، وheredoc.
8. **الأرقام والتواريخ** (s38–s41): تقريب وتنسيق، و`DateTimeImmutable` و`modify`/`diff`/`format`.
9. **JSON والملفات** (s42–s47): `json_encode` و`json_decode` مع العربي، وقراءة/كتابة ملف وCSV.
10. **ضم الملفات والتصحيح** (s48–s53): `require` و`include`، و`print_r`/`var_dump`، و`try`/`catch`.
11. **القفلة** (s54–s63): مثال صغير بيجمع اللي خدناه، 5 أخطاء بتتكرر، وتشيك ليست للارافيل.

## الكود

كل ملف في الحلقة موجود هنا. شغّله بأمر واحد من الفولدر ده:

```bash
php 01-variables.php
```

| الملف | بيعرض إيه |
|---|---|
| `01-variables.php` | تعريف المتغيرات وطباعتها |
| `02-types.php` | `var_dump` على كل نوع |
| `03-comparison.php` | `==` مقابل `===` |
| `04-isset-empty.php` | `isset` و`empty` على `0` و`''` و`null` |
| `05-arrays.php` | مصفوفة مهام: قراءة، إضافة، حذف |
| `06-array-functions.php` | `array_map` و`array_filter` و`array_column` و`array_sum` |
| `07-conditions.php` | `if`/`elseif`/`else` و`match` و`??` |
| `08-loops.php` | `foreach` بالمفاتيح، `for`، `while`، `break`/`continue` |
| `09-functions.php` | أنواع الباراميترات والمخرج، `named arguments`، `variadic` |
| `10-closures.php` | `closure` مع `use`، و`arrow function` |
| `11-strings.php` | لصق، `explode`، `implode`، `trim`، `str_pad`، `mb_*` |
| `12-heredoc.php` | نص طويل من غير تهريب |
| `13-numbers.php` | تقريب، `number_format`، القسمة الصحيحة |
| `14-dates.php` | `DateTimeImmutable`، `modify`، `diff`، `format` |
| `15-json.php` | `json_encode`/`json_decode` مع `JSON_UNESCAPED_UNICODE` |
| `16-files.php` | كتابة وقراءة ملف، وCSV بـ `fputcsv`/`fgetcsv` |
| `17-errors.php` | `try`/`catch`/`finally` واستثناء مخصص |
| `18-destructuring.php` | تفكيك مصفوفة و`list()` |
| `19-scope.php` | الدالة مش شايفة اللي بره |
| `20-include.php` | `require` و`require_once` |
| `21-debug.php` | `print_r` و`var_dump` و`json_encode` للتصحيح |
| `22-mini-example.php` | المثال اللي بيجمع الحلقة كلها ويطلع JSON |
| `23-config.php` | ملف إعدادات بيرجع مصفوفة (بيتضم في `20-include.php`) |

`16-files.php` بيكتب في `storage/`، والفولدر ده بيتعمل تلقائي وقت التشغيل ومش مرفوع في الريبو.

## إعادة البناء

```bash
cd course/01-php-basics/render
python3 scenes.py            # لو عدلت النص في scenes.py
python3 render_stills.py
python3 build_video.py
python3 make_thumbnail.py
```

التفاصيل والإعدادات الثابتة في [render/README.md](render/README.md).
