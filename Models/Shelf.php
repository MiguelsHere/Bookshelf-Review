<?php
include_once 'Common.php';

class Shelf
{
    private $conn;
    private const AREA = "Model-Shelf";

    private function can_review(): bool
    {
        try {
            $query = "SELECT can_review FROM user WHERE user_id = :user_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":user_id", $_SESSION['user_id']);

            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row && $row['can_review'] == 1) {
                $_SESSION['alert'] = "Erro. Não pode criar/atualizar reviews.";
                return true;
            }
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            return false;
        }
        return true;
    }

    private function is_info_valid(string $feedback, string $reviewTitle, string $review): bool
    {
        if ($feedback != "LIKE" && $feedback != "DISLIKE" && $feedback != "NEITHER") {
            $_SESSION['alert'] = "A review tem de ter feedback";
            return false;
        }
        if (strlen($reviewTitle) > 100 || $reviewTitle == '') {
            $_SESSION['alert'] = "A review tem de ter um titulo entre 1 a 100 carateres.";
            return false;
        }
        if (strlen($review) > 10000) {
            $_SESSION['alert'] = "A review pode ter no máximo 10000 carateres.";
            return false;
        }

        return true;
    }

    public function __construct($db)
    {
        $this->conn = $db;
    }

    function create_review(int $bookId, string $feedback, string $reviewTitle, string $review, $isFavorite): bool
    {
        try {
            if (!$this->can_review()) {
                return false;
            }

            if (!$this->is_info_valid($feedback, $reviewTitle, $review)) {
                return false;
            }

            if ($review == '') {
                $review = null;
            }

            if ($isFavorite == "on") {
                $isFavorite = 1;
            }

            if ($isFavorite == null) {
                $isFavorite = 0;
            }

            $query = "INSERT INTO shelf(user_id, book_id, feedback, review_title, review, is_favorite) VALUES(:user_id, :book_id, :feedback, :review_title, :review, :is_favorite)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":user_id", $_SESSION['user_id']);
            $stmt->bindParam(":book_id", $bookId);
            $stmt->bindParam(":feedback", $feedback);
            $stmt->bindParam(":review_title", $reviewTitle);
            $stmt->bindValue(":review", $review);
            $stmt->bindValue(":is_favorite", $isFavorite);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Sucesso. Review Criada.";
        return true;
    }

    function update_review(int $bookId, string $feedback, string $reviewTitle, string $review, $isFavorite): bool
    {
        try {

            if (!$this->can_review()) {
                return false;
            }

            if (!$this->is_info_valid($feedback, $reviewTitle, $review)) {
                return false;
            }

            if ($review == '') {
                $review = null;
            }

            if ($isFavorite == "on") {
                $isFavorite = 1;
            }

            if ($isFavorite == null) {
                $isFavorite = 0;
            }

            $query = "UPDATE shelf SET feedback = :feedback, review_title = :review_title, review = :review, is_favorite = :is_favorite 
            WHERE book_id = :book_id AND user_id = :user_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":feedback", $feedback);
            $stmt->bindParam(":review_title", $reviewTitle);
            $stmt->bindValue(":review", $review);
            $stmt->bindValue(":is_favorite", $isFavorite);
            $stmt->bindParam(":book_id", $bookId);
            $stmt->bindParam(":user_id", $_SESSION['user_id']);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Sucesso. Review Atualizada.";
        return true;
    }

    function delete_review_self(int $bookId): bool
    {
        try {
            $query = "DELETE FROM shelf WHERE book_id = :book_id and user_id = :user_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":book_id", $bookId);
            $stmt->bindParam(":user_id", $_SESSION['user_id']);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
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
            GROUP BY book.book_id
            ORDER BY score DESC
            LIMIT 9";

            $stmt = $this->conn->prepare($query);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_review_edit(int $bookId)
    {
        try {
            $query = "SELECT book.book_id, book.ISBN, book.title, book.publisher, book.genre, book.author,
            shelf.feedback, shelf.review_title, shelf.review, shelf.is_favorite 
            FROM book 
            LEFT JOIN shelf ON shelf.book_id = book.book_id AND shelf.user_id = :user_id
            WHERE book.book_id = :book_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":book_id", $bookId);
            $stmt->bindParam(":user_id", $_SESSION['user_id']);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function fetch_review(int $shelfId)
    {
        try {
            $query = "SELECT shelf.shelf_id, book.book_id, book.ISBN, book.title, book.publisher, book.genre, book.author,
            shelf.feedback, shelf.review_title, shelf.review, shelf.is_favorite,
            user.user_name
            FROM shelf
            JOIN book ON book.book_id = shelf.book_id
            JOIN user ON user.user_id = shelf.user_id
            WHERE shelf.shelf_id = :shelf_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":shelf_id", $shelfId);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function fetch_reviews_book(int $bookId)
    {
        try {
            $query = "SELECT shelf.shelf_id, shelf.review_title, shelf.feedback, user.user_name
            FROM shelf
            JOIN user ON user.user_id = shelf.user_id
            WHERE shelf.book_id = :book_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":book_id", $bookId);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_reviews_filter(int $bookId, string $feedback)
    {
        try {
            $query = "SELECT shelf.shelf_id, shelf.review_title, shelf.feedback, user.user_name
            FROM shelf
            JOIN user ON user.user_id = shelf.user_id
            WHERE shelf.book_id = :book_id AND shelf.feedback = :feedback";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":book_id", $bookId);

            $stmt->bindParam(":feedback", $feedback);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_reviews_self()
    {
        try {
            $query = "SELECT shelf.shelf_id, book.book_id , ISBN, title, publisher, genre, author, feedback, is_favorite FROM book
            JOIN shelf ON shelf.book_id = book.book_id
            WHERE shelf.user_id = :user_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":user_id", $_SESSION['user_id']);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

        function fetch_reviews_favorite()
    {
        try {
            $query = "SELECT shelf.shelf_id, book.book_id , ISBN, title, publisher, genre, author, feedback, is_favorite FROM book
            JOIN shelf ON shelf.book_id = book.book_id
            WHERE shelf.user_id = :user_id and shelf.is_favorite = 1";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":user_id", $_SESSION['user_id']);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // MODERATOR

    function delete_review(int $shelfId): bool
    {
        try {

            if (!Common::is_mod($this->conn)) {
                return false;
            }

            $query = "DELETE FROM shelf WHERE shelf_id = :shelf_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":shelf_id", $shelfId);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Successo. Review Apagada.";
        return true;
    }
}
