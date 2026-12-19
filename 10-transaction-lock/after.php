<?php

// بعد: transaction عشان كل الخطوات تنجح مع بعض أو ترجع كلها،
// و lockForUpdate عشان الصف يتقفل لحد ما العملية تخلص، فمفيش طلبين يقرأوا نفس الرصيد.
DB::transaction(function () use ($id, $amount) {
    $student = Student::whereKey($id)->lockForUpdate()->firstOrFail();

    if ($student->balance < $amount) {
        throw new \RuntimeException('الرصيد مش كافي');
    }

    $student->decrement('balance', $amount);

    Payment::create([
        'student_id' => $student->id,
        'amount'     => $amount,
    ]);
});
