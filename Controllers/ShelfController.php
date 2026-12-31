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

        if ($_POST['favorite']) {

            $shelf = $this->shelf->fetch_reviews_favorite();
        }

        include 'Views/Shelf/shelf.php';
    }

    function review_book(int $id)
    {
        if (!CommonController::is_logged_in()) {
            header("Location: index.php?action=login");
            exit;
        }

        $shelf = $this->shelf->fetch_review_edit($id);

        if ($_POST) {
            if ($_POST['delete']) {
                $this->shelf->delete_review_self($id);
                header("Location: index.php?action=book-list");
                exit;
            }
            if ($_POST['update']) {
                $this->shelf->update_review($id, $_POST['feedback'], trim($_POST['review_title']), trim($_POST['review']), $_POST['favorite']);
                header("Location: index.php?action=book-list");
                exit;
            }

            $this->shelf->create_review($id, $_POST['feedback'], trim($_POST['review_title']), trim($_POST['review']), $_POST['favorite']);
            header("Location: index.php?action=review-book&id=" . $id);
            exit;
        }

        include 'Views/Shelf/book_review.php';
    }

    function list_reviews(int $id)
    {

        $shelf = $this->shelf->fetch_reviews_book($id);

        if ($_POST['feedback']) {

            $shelf = $this->shelf->fetch_reviews_filter($id, $_POST['feedback']);
        }

        include 'Views/Shelf/review_list.php';
    }

    function see_review(int $shelfId)
    {

        $shelf = $this->shelf->fetch_review($shelfId);


        include 'Views/Shelf/see_review.php';
    }



    function delete_review_mod(int $shelfId)
    {

        $this->shelf->delete_review($shelfId);

        header("Location: index.php?action=book-list");
    }

    function list_most_liked()
    {
        $books = $this->shelf->list_most_liked();

        include 'Views/home.php';
    }
}
