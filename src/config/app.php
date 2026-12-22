<?php
// config/app.php — настройки приложения. Файл возвращает массив.

return [
    'name'         => 'Учёт посещаемости студентов',   // название системы
    'debug'        => false,               // true — в ответе 500 показывается текст ошибки (только при разработке!)
    'token_ttl'    => 7200,               // срок жизни токена входа, секунд (2 часа)
    'cors_origins' => [],                 // адреса клиентов с ДРУГОГО origin, которым разрешён доступ к API
                                          // (пример: ['http://localhost:5500']); для клиента с того же адреса не нужно

    // Подключение к PostgreSQL. Значения можно переопределить переменными окружения, например:
    //   DB_PORT=5433 php -S localhost:8000 -t public
    // (в рабочей системе пароль хранится не в коде, а в переменных окружения или в файле .env вне репозитория)
    'queue' => [
        'mode' => getenv('QUEUE_MODE') ?: 'async',
        'host' => getenv('REDIS_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('REDIS_PORT') ?: 6379),
        'prefix' => 'attendance14:',
        'timeout' => 0.5,
        'read_timeout' => 10,
        'max_attempts' => 3,
        'backoff' => (int) (getenv('QUEUE_BACKOFF') !== false ? getenv('QUEUE_BACKOFF') : 2),
        'notify_seconds' => (float) (getenv('NOTIFY_SECONDS') !== false ? getenv('NOTIFY_SECONDS') : 2),
        'report_seconds' => (float) (getenv('REPORT_SECONDS') !== false ? getenv('REPORT_SECONDS') : 2),
    ],
    'cache' => [
        'enabled' => getenv('CACHE_ENABLED') !== '0',
        'host' => getenv('REDIS_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('REDIS_PORT') ?: 6379),
        'prefix' => 'attendance14:',
        'timeout' => 0.5,
    ],
    'search'=>[
        'enabled'=>getenv('SEARCH_ENABLED')!=='0',
        'url'=>rtrim(getenv('OPENSEARCH_URL')?:'http://127.0.0.1:'.(getenv('OPENSEARCH_PORT')?:9200),'/'),
        'index'=>'attendance_efim', 'connect_timeout'=>1, 'timeout'=>30,
    ],
    'db' => [
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => (int) (getenv('DB_PORT') ?: 5432),
        'name'     => getenv('DB_NAME') ?: 'attendance_lab14',
        'user'     => getenv('DB_USER') ?: 'postgres',
        'password' => getenv('DB_PASSWORD') ?: 'secret',
    ],
    'clickhouse' => [
        'enabled'         => getenv('CLICKHOUSE_ENABLED') !== '0',
        'url'             => rtrim(getenv('CLICKHOUSE_URL') ?: 'http://127.0.0.1:' . (getenv('CLICKHOUSE_PORT') ?: '8123'), '/'),
        'database'        => 'analytics',
        'user'            => getenv('CLICKHOUSE_USER') ?: 'app',
        'password'        => getenv('CLICKHOUSE_PASSWORD') ?: 'secret',
        'connect_timeout' => 1,           // секунд на подключение: недоступный ClickHouse не должен «вешать» запрос
        'timeout'         => 60,          // секунд на выполнение запроса (аналитические запросы бывают долгими)
        'export_batch'    => 5000,        // сколько событий переносится за один раз (одна вставка в ClickHouse)
    ],
];
