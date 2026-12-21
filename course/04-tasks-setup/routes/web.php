<?php

use Illuminate\Support\Facades\Route;

// الترحيب الافتراضي اللي بييجي مع لارافيل
Route::get('/', function () {
    return view('welcome');
});

// أول route في مشروع التسكات: بيرجع لينك اسمه /tasks
Route::get('/tasks', function () {
    return [
        ['id' => 1, 'title' => 'أراجع كود الحلقة', 'done' => true],
        ['id' => 2, 'title' => 'أكتب تسكات الأسبوع', 'done' => false],
        ['id' => 3, 'title' => 'أرتب الديسك', 'done' => false],
    ];
});

// route بياخد متغير من المسار
Route::get('/tasks/{id}', function (int $id) {
    return ['id' => $id, 'title' => "التسك رقم {$id}"];
})->whereNumber('id');
