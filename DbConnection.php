<?php

class DbConncetion
{
    private static $connection = null;

    public static function getConnection()
    {
        require "config.php";
        if (self::$connection == null)
            try {
                self::$connection = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
            } catch (PDOException $e) {
                echo $e->getMessage();
            }
        return self::$connection;
    }
}
