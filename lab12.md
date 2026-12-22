# Лабораторна робота №12: Налаштування СКБД MySQL та перевірка з'єднання через PDO

## Лістинг `test_db.php`

```php
<?php

declare(strict_types=1);

$host = '127.0.0.1';
$port = '3306';
$dbname = 'task_manager';$username = 'root';
$password = '';$charset = 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn,$username, $password,$options);
    $tables =$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $tasks = in_array('tasks',$tables, true)
        ? $pdo->query('SELECT * FROM tasks ORDER BY id ASC')->fetchAll()
        : [];
} catch (PDOException $e) {
    $errorMessage =$e->getMessage();
}

Скріншоти: 
![Таблиці та дані в MySQL](images/DATABASE.png)
![Успішна діагностика PDO](images/databade_sait.png)