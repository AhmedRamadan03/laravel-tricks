<?php

// قبل: select * بيجيب كل الأعمدة، ومعاها أعمدة نصية طويلة (الوصف، الوصف المختصر، الوصف في السيو).
// في جدول فيه 100 ألف صف ده فرق كبير في الذاكرة ووقت النقل.
$students = Student::where('grade_id', $gradeId)->get();

foreach ($students as $student) {
    echo $student->name;
}
