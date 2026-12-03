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
                // testar
                $this->book->update_book(
                    trim($_POST['ISBN']),
                    trim($_POST['title']),
                    trim($_POST['publisher']),
                    $_POST['genre'],
                    trim($_POST['author']),
                    trim($_POST['description']),
                    $id
                );
                header("Location: index.php?action=book-update");
                exit;
            }
        } else {
            header("Location: index.php");
            exit;
        }

        include 'Views/Book/book.php';
    }

    function insert_book() // testar
    {
        if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']) {
            if ($_POST) {
                $this->book->insert_book(
                    trim($_POST['ISBN']),
                    trim($_POST['title']),
                    trim($_POST['publisher']),
                    $_POST['genre'],
                    trim($_POST['author']),
                    trim($_POST['description'])
                );
                header("Location: index.php?action=insert_book");
                exit;
            }
        } else {
            header("Location: index.php");
            exit;
        }

        include 'Views/Book/book_insert.php';
    }
}
