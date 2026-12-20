<?php

// قبل: بنخصم من رصيد الطالب، وبعدين نسجّل الدفعة.
// لو السيرفر وقع بين السطرين، الفلوس اتخصمت والدفعة مش متسجلة.
// ولو طلبين وصلوا في نفس اللحظة، ممكن الاتنين يقرأوا نفس الرصيد ويخصموا غلط.
$student = Student::find($id);

if ($student->balance >= $amount) {
    $student->decrement('balance', $amount);
    Payment::create(['student_id' => $id, 'amount' => $amount]);
}
