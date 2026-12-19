<?php

// بعد: chunkById بيمشي على الجدول بمفتاح أساسي، ألف صف في المرة.
// أسرع من chunk() في الجداول الكبيرة لأنه بيستخدم where id > آخر id بدل offset.
Student::chunkById(1000, function ($students) {
    foreach ($students as $student) {
        $student->notify(new SendMonthlyReport());
    }
});
