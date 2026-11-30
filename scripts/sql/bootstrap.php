<?php

declare(strict_types=1);

/**
 * Общие помощники для SQL-сценариев.
 * Подключение и печать плана запроса в одном месте, чтобы сценарии читались как рассказ.
 */

function sql_connection(): PDO
{
    return new PDO(
        getenv('DATABASE_DSN') ?: 'pgsql:host=database;port=5432;dbname=architecture_lab',
        getenv('DATABASE_USER') ?: 'app',
        getenv('DATABASE_PASSWORD') ?: 'app',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
    );
}

/**
 * Выполняет EXPLAIN ANALYZE и возвращает план построчно.
 *
 * @return list<string>
 */
function sql_explain_plan(PDO $pdo, string $query): array
{
    $statement = $pdo->query('EXPLAIN (ANALYZE) ' . $query);

    if ($statement === false) {
        throw new RuntimeException('EXPLAIN failed.');
    }

    /** @var list<array{string}> $rows */
    $rows = $statement->fetchAll(PDO::FETCH_NUM);

    $plan = [];

    foreach ($rows as $row) {
        $plan[] = $row[0];
    }

    return $plan;
}

function sql_print_plan(PDO $pdo, string $title, string $query): void
{
    echo PHP_EOL . '--- ' . $title . ' ---' . PHP_EOL;

    foreach (sql_explain_plan($pdo, $query) as $line) {
        echo $line . PHP_EOL;
    }
}
