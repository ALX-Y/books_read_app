<?php

declare(strict_types=1);


function get_pdo(): PDO {
    $configPath = __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
    if (!file_exists($configPath)) {
        http_response_code(500);
        exit('Отсутствует файл конфигурации src/config.php. Скопируйте src/config.sample.php.');
    }

    /** @var array{db_host:string,db_port:int,db_name:string,db_user:string,db_pass:string,db_charset:string} $cfg */
    $cfg = require $configPath;

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['db_host'], $cfg['db_port'], $cfg['db_name'], $cfg['db_charset']);

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], $options);
}


function get_int_from_query(string $name): ?int {
    if (!isset($_GET[$name])) {
        return null;
    }
    $value = filter_var($_GET[$name], FILTER_VALIDATE_INT);
    return $value === false ? null : $value;
}


function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


