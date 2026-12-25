<?php

class Database
{
    private $host = "localhost";
    private $db_name = "bookshelf_db";
    private $username = "root";
    private $password = "";
    private $conn = null;

    public function getConnection()
    {
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8mb4");
        } catch (PDOException $e) {

            $path = "Logs/" . " " . date('d-m-Y') . " Database" . ".txt";
            $info = "[". date('H:i:s') . "] " . $e->getMessage() . "\n";
            error_log($info, 3, $path);
        }
        return $this->conn;
    }
}
