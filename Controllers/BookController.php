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

    function fetch_book($id)
    {
        $book = $this->book->fetch_book($id);

        include 'Views/Book/book.php';
    }
}
