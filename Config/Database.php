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
            $path = "/Logs/database/" . date('H:i:s') . " " . date('d-m-Y') . ".txt";
            error_log($e->getMessage(), 3, $path);
        }
        return $this->conn;
    }
}
