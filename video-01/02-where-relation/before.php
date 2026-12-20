<?php

// قبل: بنجيب كل الكورسات اللي فيها امتحانات، وبعدين نفلتر في PHP.
// ده بيحمّل آلاف الصفوف في الذاكرة عشان نستخدم عشرين منها.
$courses = Course::all()->filter(function ($course) {
    return $course->exams()->where('status', 'published')->exists();
});
