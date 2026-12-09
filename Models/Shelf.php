<?php
include_once 'Common.php';

class Shelf
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    function list_most_liked()
    {
        try {
            $query = "SELECT book.book_id , ISBN, title, publisher, genre, author, SUM(shelf.feedback = 'LIKE') - SUM(shelf.feedback = 'DISLIKE') AS score  FROM book
            JOIN shelf ON shelf.book_id = book.book_id
            ORDER BY SUM(shelf.feedback = 'LIKE') - SUM(shelf.feedback = 'DISLIKE') DESC
            LIMIT 9";

            $stmt = $this->conn->prepare($query);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
