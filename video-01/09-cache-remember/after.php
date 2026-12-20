<?php

// بعد: Cache::remember بيجيب من الكاش لو موجود، ولو مش موجود بينفّذ وينزّل النتيجة.
// مفتاح واضح + مدة معقولة. وبتنسى الكاش لما البيانات تتغير:
//     Cache::forget('grades:all');
$grades = Cache::remember('grades:all', now()->addDay(), function () {
    return Grade::with('stages')->get();
});

$subjects = Cache::remember('subjects:active', now()->addHours(6), function () {
    return Subject::where('is_active', true)->get();
});

$stats = Cache::remember('exams:stats', now()->addMinutes(30), function () {
    return DB::table('exams')->selectRaw('count(*) as total, avg(grade) as avg_grade')->first();
});
