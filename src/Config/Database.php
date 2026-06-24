<?php

namespace Src\Config;

use PDO;

class Database
{
    public static function connect()
    {
        return new PDO(
            dsn: 'mysql:host=localhost;dbname=api_restfull;charset=utf8',
            username: 'root',
            password: '',
            options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
}