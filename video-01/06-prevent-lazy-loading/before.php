<?php

// قبل: الكود شغال، لكن كل $course->teacher جوه الـ loop بيعمل استعلام لوحده.
// المشكلة مش بتظهر غير لما البيانات تكتر، ووقتها بتلاقي 200 استعلام في الصفحة.
$courses = Course::where('is_active', true)->get();

foreach ($courses as $course) {
    echo $course->teacher->name;
}
