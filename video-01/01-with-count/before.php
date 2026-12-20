<?php

// قبل: بنجيب كل كورسات المدرس، وبعدين نعمل استعلام لكل كورس عشان نعرف عدد الطلبة.
// لو عنده 50 كورس، ده 51 استعلام لقائمة واحدة.
$courses = Course::where('teacher_id', $teacherId)->get();

foreach ($courses as $course) {
    echo $course->title . ' - ' . $course->students()->count() . ' طالب';
}
