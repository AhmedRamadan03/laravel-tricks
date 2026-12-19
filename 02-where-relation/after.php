<?php

// بعد: whereRelation بتعمل الشرط جوه قاعدة البيانات، فبترجع الصفوف المطلوبة بس.
// ولو عايز النقيض: whereDoesntHave('exams', fn ($q) => $q->where('status', 'published')).
$courses = Course::whereRelation('exams', 'status', 'published')->get();
