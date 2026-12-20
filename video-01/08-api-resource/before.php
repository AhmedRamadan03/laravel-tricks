<?php

// قبل: بنرجّع الموديل زي ما هو من الكنترولر.
// ده بيكشف كل الأعمدة: الإيميل، رقم الموبايل، created_by، وأي عمود داخلي في الجدول.
Route::get('/students', function () {
    return Student::all();
});
