<?php

// بعد: بنجيب الأعمدة اللي الشاشة محتاجاها بس.
// خد بالك: لو هتستخدم الموديل في علاقة أو في update، لازم تكون مختار المفتاح الأساسي.
$students = Student::query()
    ->select(['id', 'name'])
    ->where('grade_id', $gradeId)
    ->get();
