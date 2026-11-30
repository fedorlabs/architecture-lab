<?php

declare(strict_types=1);

/**
 * Сценарий 1: индексы и EXPLAIN ANALYZE.
 *
 * Один и тот же запрос выполняется до и после создания индекса.
 * Смотреть на тип сканирования (Seq Scan vs Index Scan) и время выполнения.
 */

require_once __DIR__ . '/bootstrap.php';

$pdo = sql_connection();

echo 'Подготовка: таблица orders на 100 000 строк...' . PHP_EOL;

$pdo->exec('DROP TABLE IF EXISTS orders');
$pdo->exec('
    CREATE TABLE orders (
        id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
        customer_id INT NOT NULL,
        status TEXT NOT NULL,
        total INT NOT NULL
    )
');
$pdo->exec("
    INSERT INTO orders (customer_id, status, total)
    SELECT
        (random() * 999 + 1)::int,
        (ARRAY['placed', 'paid', 'cancelled'])[(random() * 2 + 1)::int],
        (random() * 10000)::int
    FROM generate_series(1, 100000)
");

// ANALYZE собирает статистику таблицы — без нее планировщик строит план вслепую.
$pdo->exec('ANALYZE orders');

$find_by_customer = 'SELECT * FROM orders WHERE customer_id = 42';

sql_print_plan($pdo, 'Запрос по customer_id БЕЗ индекса: полное сканирование таблицы', $find_by_customer);

echo PHP_EOL . 'Создаем индекс...' . PHP_EOL;
$pdo->exec('CREATE INDEX idx_orders_customer_id ON orders (customer_id)');

sql_print_plan($pdo, 'Тот же запрос С индексом: читаем только нужные строки', $find_by_customer);

echo PHP_EOL . 'Что сравнить в двух планах:' . PHP_EOL;
echo '  - Seq Scan -> Index Scan: тип доступа к данным' . PHP_EOL;
echo '  - Execution Time: реальное время по EXPLAIN ANALYZE' . PHP_EOL;
echo '  - Buffers/Rows Removed by Filter: сколько лишнего прочитано' . PHP_EOL;
