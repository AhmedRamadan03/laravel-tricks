<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE tasks (id INTEGER PRIMARY KEY, title TEXT, done INTEGER)');
$pdo->exec("INSERT INTO tasks (title, done) VALUES ('اكتب الحلقة', 0), ('راجع الكود', 1), ('ارفع الفيديو', 0), ('رد على الكومنتات', 1)");

// فلتر بقيمة جاية من بره: دايمًا prepared، مش لصق نص.
$stmt = $pdo->prepare('SELECT id, title FROM tasks WHERE done = :done ORDER BY id DESC LIMIT :limit');
$stmt->bindValue(':done', 1, PDO::PARAM_INT);
$stmt->bindValue(':limit', 2, PDO::PARAM_INT);
$stmt->execute();

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo $row['id'] . ' — ' . $row['title'] . "\n";
}

echo "\nإجمالي اللي خلص: " . $pdo->query('SELECT COUNT(*) FROM tasks WHERE done = 1')->fetchColumn() . "\n";
