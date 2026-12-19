<?php

// قبل: كل فتحة للصفحة بتعمل نفس الاستعلامات التلاتة.
// الصفحة دي بتتفتح ألف مرة في اليوم، والبيانات بتتغير مرة في الأسبوع.
$grades  = Grade::with('stages')->get();
$subjects = Subject::where('is_active', true)->get();
$stats   = DB::table('exams')->selectRaw('count(*) as total, avg(grade) as avg_grade')->first();
