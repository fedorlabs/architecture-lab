<?php

declare(strict_types=1);

/**
 * Сценарий 2: конкурентные обновления и блокировки.
 *
 * Два подключения имитируют два параллельных запроса, которые списывают остаток.
 * Демо А показывает потерянное обновление без блокировки,
 * демо Б — защиту через SELECT ... FOR UPDATE.
 */

require_once __DIR__ . '/bootstrap.php';

$first = sql_connection();
$second = sql_connection();

$setup = static function (PDO $pdo, int $quantity): void {
    $pdo->exec('DROP TABLE IF EXISTS stock');
    $pdo->exec('CREATE TABLE stock (id INT PRIMARY KEY, quantity INT NOT NULL)');
    $pdo->exec('INSERT INTO stock (id, quantity) VALUES (1, ' . $quantity . ')');
};

$read_quantity = static function (PDO $pdo, bool $for_update = false): int {
    $statement = $pdo->query('SELECT quantity FROM stock WHERE id = 1' . ($for_update ? ' FOR UPDATE' : ''));

    if ($statement === false) {
        throw new RuntimeException('SELECT failed.');
    }

    return (int) $statement->fetchColumn();
};

// --- Демо А: потерянное обновление ------------------------------------------

$setup($first, 10);

echo 'Демо А: два заказа одновременно читают остаток 10 и оба списывают по 1.' . PHP_EOL;

$first->beginTransaction();
$second->beginTransaction();

// Оба запроса прочитали ОДНО И ТО ЖЕ значение, пока никто не зафиксировал изменения.
$first_seen = $read_quantity($first);
$second_seen = $read_quantity($second);

$first->exec('UPDATE stock SET quantity = ' . ($first_seen - 1) . ' WHERE id = 1');
$first->commit();

// Второй запрос пишет поверх, не зная, что первый уже списал единицу.
$second->exec('UPDATE stock SET quantity = ' . ($second_seen - 1) . ' WHERE id = 1');
$second->commit();

$final = $read_quantity($first);
echo 'Остаток после двух списаний: ' . $final . ' (ожидали 8, потеряли одно списание)' . PHP_EOL;

// --- Демо Б: SELECT ... FOR UPDATE ------------------------------------------

$setup($first, 10);

echo PHP_EOL . 'Демо Б: то же самое, но чтение берет блокировку строки.' . PHP_EOL;

$first->beginTransaction();
$first_seen = $read_quantity($first, true); // строка заблокирована до конца транзакции

$second->beginTransaction();

try {
    // NOWAIT вместо ожидания: второй запрос сразу узнает, что строка занята.
    $second->query('SELECT quantity FROM stock WHERE id = 1 FOR UPDATE NOWAIT');
    echo 'Неожиданно: блокировки не было' . PHP_EOL;
} catch (PDOException $exception) {
    echo 'Второй запрос получил ошибку блокировки и может безопасно повторить позже.' . PHP_EOL;
    $second->rollBack();
}

$first->exec('UPDATE stock SET quantity = ' . ($first_seen - 1) . ' WHERE id = 1');
$first->commit();

// Повторная попытка уже после фиксации первого запроса: читаем свежее значение.
$second->beginTransaction();
$second_seen = $read_quantity($second, true);
$second->exec('UPDATE stock SET quantity = ' . ($second_seen - 1) . ' WHERE id = 1');
$second->commit();

$final = $read_quantity($first);
echo 'Остаток после двух списаний: ' . $final . ' (корректные 8, оба списания учтены)' . PHP_EOL;

echo PHP_EOL . 'Вывод:' . PHP_EOL;
echo '  - read-modify-write без блокировки теряет обновления при гонке' . PHP_EOL;
echo '  - FOR UPDATE сериализует доступ к строке; NOWAIT превращает ожидание в явную ошибку' . PHP_EOL;
echo '  - альтернатива: атомарный UPDATE ... SET quantity = quantity - 1 с проверкой в WHERE' . PHP_EOL;
