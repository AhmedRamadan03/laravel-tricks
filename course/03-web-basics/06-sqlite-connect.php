<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('CREATE TABLE tasks (id INTEGER PRIMARY KEY, title TEXT, done INTEGER DEFAULT 0)');

$insert = $pdo->prepare('INSERT INTO tasks (title, done) VALUES (?, ?)');
$insert->execute(['اكتب الحلقة', 0]);
$insert->execute(['راجع الكود', 1]);
$insert->execute(['ارفع الفيديو', 0]);

echo "آخر id اتضاف: " . $pdo->lastInsertId() . "\n";
echo "عدد الصفوف: " . $pdo->query('SELECT COUNT(*) FROM tasks')->fetchColumn() . "\n";

foreach ($pdo->query('SELECT id, title, done FROM tasks') as $row) {
    printf("%d  %-16s %s\n", $row['id'], $row['title'], $row['done'] ? 'خلصت' : 'لسه');
}
