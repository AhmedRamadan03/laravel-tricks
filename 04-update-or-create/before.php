<?php

// قبل: بنسأل الأول، وبعدين نعمل create أو update.
// بين السؤال والكتابة ممكن طلب تاني يعمل نفس الحاجة، فبيطلع صفين أو خطأ unique.
$attendance = Attendance::where('student_id', $studentId)
    ->where('session_id', $sessionId)
    ->first();

if ($attendance) {
    $attendance->update(['status' => 'present']);
} else {
    Attendance::create([
        'student_id' => $studentId,
        'session_id' => $sessionId,
        'status'     => 'present',
    ]);
}
