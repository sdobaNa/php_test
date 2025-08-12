<?php

class DbConncetion
{
    private $connection = null;

    public function getConnection()
    {
        require "config.php";
        if ($this->connection == null)
            try {
                $this->connection = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
            } catch (PDOException $e) {
                echo $e->getMessage();
            }
        return $this->connection;
    }
}
