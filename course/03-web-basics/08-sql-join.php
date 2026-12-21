<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT)');
$pdo->exec('CREATE TABLE tasks (id INTEGER PRIMARY KEY, user_id INTEGER, title TEXT)');
$pdo->exec("INSERT INTO users (name) VALUES ('أحمد'), ('سارة'), ('خالد')");
$pdo->exec("INSERT INTO tasks (user_id, title) VALUES (1, 'اكتب الحلقة'), (1, 'راجع الكود'), (2, 'ارسم الثامبنيل')");

$sql = 'SELECT users.name, tasks.title
        FROM tasks
        JOIN users ON users.id = tasks.user_id
        ORDER BY users.name, tasks.title';

foreach ($pdo->query($sql) as $row) {
    echo $row['name'] . ' ← ' . $row['title'] . "\n";
}

echo "\nمين معندوش مهام؟\n";
$sql = 'SELECT users.name FROM users
        LEFT JOIN tasks ON tasks.user_id = users.id
        WHERE tasks.id IS NULL';
foreach ($pdo->query($sql) as $row) {
    echo $row['name'] . "\n";
}
