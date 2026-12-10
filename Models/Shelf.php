<?php
include_once 'Common.php';

class Shelf
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    function create_review(int $bookId, string $feedback, string $reviewTitle, string $review, bool $isFavorite, string $category): bool
    {
        try {
            $query = "INSERT INTO shelf(user_id, book_id, feedback, review_title, review, is_favorite, user_category) VALUES(:user_id, :book_id, :feedback, :review_title, :review, :is_favorite, user_category)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":user_id", $_SESSION['user_id']);
            $stmt->bindParam(":book_id", $bookId);
            $stmt->bindParam(":feedback", $feedback);
            $stmt->bindParam(":review_title", $reviewTitle);
            $stmt->bindParam(":review", $review);
            $stmt->bindParam(":is_favorite", $isFavorite);
            $stmt->bindParam(":user_category", $category);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Sucesso. Review Criada.";
        return true;
    }

    function update_review(int $shelfId, string $feedback, string $reviewTitle, string $review, bool $isFavorite, string $category): bool
    {
        try {
            $query = "UPDATE shelf SET feedback = :feedback, review_title = :review_title, review = :review, is_favorite = :is_favorite, user_category = :user_category WHERE shelf_id = :shelf_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":feedback", $feedback);
            $stmt->bindParam(":review_title", $reviewTitle);
            $stmt->bindParam(":review", $review);
            $stmt->bindParam(":is_favorite", $isFavorite);
            $stmt->bindParam(":user_category", $category);
            $stmt->bindParam(":shelf_id", $shelfId);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Sucesso. Review Atualizada.";
        return true;
    }

    function delete_review(int $shelfId): bool
    {
        try {
            $query = "DELETE FROM shelf WHERE shelf_id = :shelf_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":shelf_id", $shelfId);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Successo. Review Apagada.";
        return true;
    }

    function list_most_liked()
    {
        try {
            $query = "SELECT book.book_id , ISBN, title, publisher, genre, author, SUM(shelf.feedback = 'LIKE') - SUM(shelf.feedback = 'DISLIKE') AS score FROM book
            JOIN shelf ON shelf.book_id = book.book_id
            ORDER BY score DESC
            LIMIT 9";

            $stmt = $this->conn->prepare($query);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_reviews_book(int $bookId)
    {
        try {
            $query = "SELECT * FROM shelf WHERE book_id = :book_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":book_id", $bookId);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_reviews_user(int $userid)
    {
        try {
            $query = "SELECT * FROM shelf WHERE user_id = :user_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":user_id", $userid);

            $stmt->execute();
        } catch (PDOException $e) {

            print($e->getMessage());
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
