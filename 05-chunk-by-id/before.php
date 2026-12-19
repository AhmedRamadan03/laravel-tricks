<?php

// قبل: all() بتحمّل الجدول كله في الذاكرة مرة واحدة.
// على 500 ألف صف، السكربت بيموت بـ memory exhausted.
foreach (Student::all() as $student) {
    $student->notify(new SendMonthlyReport());
}
