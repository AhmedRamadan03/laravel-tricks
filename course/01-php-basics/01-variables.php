<?php

declare(strict_types=1);

// المتغير بيبدأ بـ $ ومش بتقول نوعه
$name = 'أحمد';
$age = 29;
$price = 149.99;

// إعادة الإسناد: نفس المتغير، قيمة جديدة
$age = 30;

// الثابت: بيتعرّف مرة واحدة ومش بيتغير
const SITE = 'laravelbelmasry';

echo "الاسم: {$name}\n";
echo "السن: {$age}\n";
echo "السعر: {$price}\n";
echo "القناة: " . SITE . "\n";
