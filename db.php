<?php

declare(strict_types=1);

function connectDatabase(): PDO
{
    $host = "localhost";
    $database = "secure_store";

    $username = getenv("DB_USER");
    $password = getenv("DB_PASSWORD");

    if (!$username || !$password) {
        throw new RuntimeException(
            "Database configuration unavailable."
        );
    }

    $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE =>
            PDO::ERRMODE_EXCEPTION,

        PDO::ATTR_DEFAULT_FETCH_MODE =>
            PDO::FETCH_ASSOC,

        PDO::ATTR_EMULATE_PREPARES =>
            false
    ]);
}
