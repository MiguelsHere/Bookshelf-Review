<?php
include_once 'Models/Shelf.php';
include_once 'CommonController.php';

class ShelfController
{
    private $db;
    private $shelf;

    public function __construct($db)
    {
        $this->db = $db;
        $this->shelf = new Shelf($this->db);
    }

    function my_shelf()
    {
        if (!CommonController::is_logged_in()) {
            header("Location: index.php?action=login");
            exit;
        }

        $shelf = $this->shelf->fetch_reviews_self($_SESSION['user_id']);

        include 'Views/Shelf/shelf.php';
    }

    function review_book(int $id)
    {
        if (!CommonController::is_logged_in()) {
            header("Location: index.php?action=login");
            exit;
        }

        include 'Views/Shelf/book_review.php';
    }

    function list_most_liked()
    {
        $books = $this->shelf->list_most_liked();

        include 'Views/home.php';
    }
}
