<?php
include_once 'Models/Book.php';

class BookController
{
    private $db;
    private $book;

    public function __construct($db)
    {
        $this->db = $db;
        $this->book = new Book($this->db);
    }

    function fetch_books()
    {
        $books = $this->book->fetch_books();

        if ($_POST['filter']) {

            $books = $this->book->fetch_books_filter($_POST['filter']);
        }

        include 'Views/Book/book_list.php';
    }

    function edit_book(int $id)
    {
        $book = $this->book->fetch_book($id);

        if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']) {
            if ($_POST) {
                if ($_POST['delete']) {
                    $this->book->delete_book($id);
                    header("Location: index.php?action=book-list");
                    exit;
                }

                $this->book->update_book(
                    trim($_POST['ISBN']),
                    trim($_POST['title']),
                    trim($_POST['publisher']),
                    $_POST['genre'],
                    trim($_POST['author']),
                    trim($_POST['description']),
                    $id
                );
                header("Location: index.php?action=book&id=" . $id);
                exit;
            }
        }

        include 'Views/Book/book.php';
    }

    function insert_book()
    {
        if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']) {
            if ($_POST) {
                $this->book->insert_book(
                    (int) $_POST['ISBN'],
                    trim($_POST['title']),
                    trim($_POST['publisher']),
                    $_POST['genre'],
                    trim($_POST['author']),
                    trim($_POST['description'])
                );
                header("Location: index.php?action=book-insert");
                exit;
            }
        } else {
            header("Location: index.php");
            exit;
        }

        include 'Views/Book/book_insert.php';
    }
}
