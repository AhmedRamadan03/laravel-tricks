<?php

// بعد (1): منع الـ lazy loading في بيئة التطوير، فأي علاقة مش متحمّلة بترمي exception
// بدل ما تعدّي بصمت. تحطها في AppServiceProvider::boot():
//     Model::preventLazyLoading(! app()->isProduction());
//
// بعد (2): حمّل العلاقة صراحة.
$courses = Course::with('teacher')->where('is_active', true)->get();

foreach ($courses as $course) {
    echo $course->teacher->name;
}
