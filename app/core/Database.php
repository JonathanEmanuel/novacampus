<?php

    class Database {
        private static $connection = null;

        public static function connect()
        {
            if (self::$connection === null) {
                $config = require __DIR__ . '/../../config/config.php';

                $host = $config['db']['host'];
                $dbname = $config['db']['name'];
                $user = $config['db']['user'];
                $password = $config['db']['password'];

                self::$connection = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8",
                    $user,
                    $password
                );

                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }

            return self::$connection;
        }
    }
?>