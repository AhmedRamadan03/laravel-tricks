<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE accounts (id INTEGER PRIMARY KEY, name TEXT, balance INTEGER)');
$pdo->exec("INSERT INTO accounts (name, balance) VALUES ('أحمد', 1000), ('سارة', 500)");

function transfer(PDO $pdo, int $from, int $to, int $amount): void
{
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE accounts SET balance = balance - ? WHERE id = ?')->execute([$amount, $from]);
        if ($amount > 100000) {
            throw new RuntimeException('الرصيد مش كفاية');
        }
        $pdo->prepare('UPDATE accounts SET balance = balance + ? WHERE id = ?')->execute([$amount, $to]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo "اتلغى التحويل: {$e->getMessage()}\n";
    }
}

transfer($pdo, 1, 2, 300);
echo "بعد تحويل سليم: ";
foreach ($pdo->query('SELECT name, balance FROM accounts') as $row) {
    echo "{$row['name']}={$row['balance']} ";
}
echo "\n";

transfer($pdo, 1, 2, 500000);
echo "بعد التحويل اللي فشل: ";
foreach ($pdo->query('SELECT name, balance FROM accounts') as $row) {
    echo "{$row['name']}={$row['balance']} ";
}
echo "\n";
