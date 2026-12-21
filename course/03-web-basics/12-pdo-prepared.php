<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT, admin INTEGER)');
$pdo->exec("INSERT INTO users (email, admin) VALUES ('ahmed@example.com', 0), ('sara@example.com', 1)");

// اللي بيدخل من المستخدم: مينفعش يبقى جزء من الاستعلام.
$input = "x' OR '1'='1";

// الغلط: لصق النص جوه الاستعلام.
$bad = "SELECT id, email FROM users WHERE email = '{$input}'";
echo "استعلام ملزوق: {$bad}\n";
try {
    echo "نتايج: " . count($pdo->query($bad)->fetchAll()) . " صف\n";
} catch (Throwable $e) {
    echo 'خطأ: ' . $e->getMessage() . "\n";
}

// الصح: الاستعلام ثابت، والقيمة بتمرر لوحدها.
$stmt = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');
$stmt->execute([$input]);
echo "نتايج بالـ prepared: " . count($stmt->fetchAll()) . " صف\n";

$stmt->execute(['ahmed@example.com']);
echo "نتايج بالإيميل الصح: " . count($stmt->fetchAll()) . " صف\n";
