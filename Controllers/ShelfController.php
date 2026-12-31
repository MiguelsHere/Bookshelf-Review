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

        $shelf = $this->shelf->fetch_reviews_self();

        include 'Views/Shelf/shelf.php';
    }

    function review_book(int $id)
    {
        if (!CommonController::is_logged_in()) {
            header("Location: index.php?action=login");
            exit;
        }

        $shelf = $this->shelf->fetch_review_book($id);

        if ($_POST) {
            if ($_POST['delete']) {

                header("Location: index.php?action=book-list");
                exit;
            }
            $this->shelf->create_review($id, $_POST['feedback'], trim($_POST['review_title']), trim($_POST['eview']), $_POST['favorite']);
            header("Location: index.php?action=review-book&id=" . $id);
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
