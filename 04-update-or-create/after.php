<?php

// بعد: updateOrCreate بتعمل الاتنين في خطوة واحدة.
// لو فيه unique index على (student_id, session_id) يبقى آمن حتى لو الطلبات متزامنة.
$attendance = Attendance::updateOrCreate(
    ['student_id' => $studentId, 'session_id' => $sessionId], // الشرط
    ['status' => 'present'],                                   // القيم اللي تتحدّث أو تتكتب
);
