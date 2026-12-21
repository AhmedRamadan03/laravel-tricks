<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE tasks (id INTEGER PRIMARY KEY, title TEXT, user_id INTEGER, done INTEGER)');

$insert = $pdo->prepare('INSERT INTO tasks (title, user_id, done) VALUES (?, ?, ?)');
for ($i = 1; $i <= 2000; $i++) {
    $insert->execute(["مهمة رقم {$i}", $i % 20, $i % 2]);
}

$sql = 'EXPLAIN QUERY PLAN SELECT * FROM tasks WHERE user_id = 7 AND done = 1';

echo "قبل الفهرس:\n";
foreach ($pdo->query($sql) as $row) {
    echo '  ' . $row['detail'] . "\n";
}

$pdo->exec('CREATE INDEX tasks_user_done ON tasks (user_id, done)');

echo "\nبعد الفهرس:\n";
foreach ($pdo->query($sql) as $row) {
    echo '  ' . $row['detail'] . "\n";
}
