<?php

declare(strict_types=1);

// مصفوفة مفهرسة
$roles = ['admin', 'teacher', 'student'];

// مصفوفة بمفاتيح
$task = [
    'title' => 'اكتب الحلقة الأولى',
    'status' => 'todo',
    'hours' => 3,
];

// مصفوفة جوه مصفوفة
$project = [
    'name' => 'كورس لارافيل',
    'tasks' => [
        ['title' => 'سكريبت', 'done' => true],
        ['title' => 'رندر', 'done' => false],
    ],
];

echo $roles[0], "\n";
echo $task['title'], "\n";
echo $project['tasks'][1]['title'], "\n";

// زيادة وقيمة افتراضية
$task['due'] = '2026-12-25';
unset($task['hours']);

echo count($task), "\n";
