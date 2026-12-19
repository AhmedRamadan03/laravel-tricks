<?php

// بعد: withCount بتحسب العدد في نفس الاستعلام الأساسي (subquery واحدة)، فالنتيجة موجودة
// في $course->students_count من غير أي استعلام إضافي.
$courses = Course::withCount('students')
    ->where('teacher_id', $teacherId)
    ->get();

foreach ($courses as $course) {
    echo $course->title . ' - ' . $course->students_count . ' طالب';
}
