<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE tasks (id INTEGER PRIMARY KEY, title TEXT, done INTEGER DEFAULT 0)');
$pdo->exec("INSERT INTO tasks (title) VALUES ('اكتب الحلقة'), ('راجع الكود'), ('ارفع الفيديو')");

$update = $pdo->prepare('UPDATE tasks SET done = 1 WHERE id = ?');
$update->execute([2]);
echo "اتعدل: " . $update->rowCount() . " صف\n";

$delete = $pdo->prepare('DELETE FROM tasks WHERE done = 1');
$delete->execute();
echo "اتمسح: " . $delete->rowCount() . " صف\n";

foreach ($pdo->query('SELECT id, title, done FROM tasks') as $row) {
    echo "{$row['id']}  {$row['title']}  {$row['done']}\n";
}
