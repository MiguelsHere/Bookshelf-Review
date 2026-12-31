<?php
include_once 'Common.php';

class Book
{
    private $conn;
    private const AREA = "Model-Book";

    private function is_info_valid(int $isbn, string $title, string $publisher,  $genre, string $author, string $description): bool
    {
        if (mb_strlen($isbn) != 13) {
            $_SESSION['alert'] = "O ISBN tem de ter 13 digitos.";
            return false;
        }
        if (mb_strlen($title) > 100 || $title == '') {
            $_SESSION['alert'] = "O titulo tem de ter entre 1 a 100 carateres.";
            return false;
        }
        if (mb_strlen($publisher) > 100 || $publisher == '') {
            $_SESSION['alert'] = "A editora tem de ter entre 1 a 100 carateres.";
            return false;
        }
        if ($genre == null || !is_array($genre)) {
            $_SESSION['alert'] = "Selecione pelo menos um género.";
            return false;
        }

        $GENRES = [
            'Terror',
            'Ação',
            'Aventura',
            'Fantasia',
            'Ficção Científica',
            'Mistério',
            'Thriller',
            'Policial',
            'Romântico',
            'Drama',
            'Comédia',
            'Sátira',
            'Ficção Histórica',
            'Guerra',
            'Western',
            'Distopia',
            'Jovem Adulto',
            'Infantil',
            'Poesia',
            'Biografia',
            'Autobiografia',
            'Memórias',
            'Não Ficção',
            'Autoajuda',
            'Filosofia',
            'Psicologia',
            'Religião',
            'Mitologia',
            'Conto de Fadas',
            'Folclore',
            'Realismo Mágico',
            'Fantasia Urbana',
            'Paranormal',
            'Steampunk',
            'Cyberpunk',
            'Ópera Espacial',
            'Novela Gráfica',
            'Romance de Formação',
            'Família',
            'Jurídico',
            'Médico',
            'Político',
            'Espionagem',
            'Desporto',
            'Viagens',
            'Culinária',
            'Arte',
            'Música',
            'Ciência',
            'Tecnologia',
            'Negócios',
            'Educação',
            'Referência',
            'Épico',
            'Tragédia'
        ];

        foreach ($genre as $validgenre) {
            if (!in_array($validgenre, $GENRES, true)) {
                $_SESSION['alert'] = "Erro. Género/s inválido/s";
                return false;
            }
        }
        if (mb_strlen($author) > 100) {
            $_SESSION['alert'] = "O autor só pode ter entre 1 a 100 carateres.";
            return false;
        }
        if (mb_strlen($description) > 10000) {
            $_SESSION['alert'] = "A descrição só pode ter entre 1 a 10000 carateres.";
            return false;
        }

        return true;
    }

    public function __construct($db)
    {
        $this->conn = $db;
    }

    function fetch_books()
    {
        try {

            $query = "SELECT book_id ,ISBN, title, publisher, genre, author FROM book";

            $stmt = $this->conn->prepare($query);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_books_filter(string $filter)
    {
        try {

            $query = "SELECT book_id ,ISBN, title, publisher, genre, author FROM book
            WHERE title LIKE :filter_title";

            $stmt = $this->conn->prepare($query);

            $stmt->bindValue(":filter_title", "%" . $filter . "%");

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function fetch_book(int $id)
    {
        try {

            $query = "SELECT book_id, ISBN, title, publisher, genre, author, book_description FROM book WHERE book_id = :book_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam("book_id", $id);

            $stmt->execute();
        } catch (PDOException $e) {

            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return null;
        }

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // MODERATOR

    function insert_book(int $isbn, string $title, string $publisher,  $genre, string $author, string $description): bool // testar
    {
        try {

            if (!Common::is_mod($this->conn)) {
                return false;
            }

            if (!$this->is_info_valid($isbn, $title, $publisher, $genre, $author, $description)) {
                return false;
            }

            if ($author == '') {
                $author = 'Desconhecido';
            }

            $query = "INSERT INTO book(ISBN, title, publisher, genre, author,book_description) VALUES(:ISBN, :title, :publisher, :genre, :author,:book_description)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":ISBN", $isbn);
            $stmt->bindParam(":title", $title);
            $stmt->bindParam(":publisher", $publisher);
            $stmt->bindParam(":genre", join(",", $genre));
            $stmt->bindParam(":author", $author);
            $stmt->bindParam(":book_description", $description);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Livro inserido com successo!";
        return true;
    }

    function delete_book(int $id): bool
    {
        try {

            if (!Common::is_mod($this->conn)) {
                return false;
            }

            $query = "DELETE FROM book WHERE book_id = :book_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":book_id", $id);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Livro apagado com successo!";
        return true;
    }

    function update_book(int $isbn, string $title, string $publisher, $genre, string $author, string $description, int $id): bool // testar
    {
        try {

            if (!Common::is_mod($this->conn)) {
                return false;
            }

            if (!$this->is_info_valid($isbn, $title, $publisher, $genre, $author, $description)) {
                return false;
            }

            if ($author == '') {
                $author = 'Desconhecido';
            }

            $query = "UPDATE book SET  ISBN = :ISBN, title = :title, publisher = :publisher, genre = :genre, author = :author, book_description = :book_description WHERE book_id = :book_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":ISBN", $isbn);
            $stmt->bindParam(":title", $title);
            $stmt->bindParam(":publisher", $publisher);
            $stmt->bindParam(":genre", join(",", $genre));
            $stmt->bindParam(":author", $author);
            $stmt->bindParam(":book_description", $description);

            $stmt->bindParam(":book_id", $id);

            $stmt->execute();
        } catch (PDOException $e) {
            Common::log_error($e->getMessage(), self::AREA);
            $_SESSION['alert'] = "Erro. Tente novamente.";
            return false;
        }
        $_SESSION['alert'] = "Livro atualizado com successo!";
        return true;
    }
}
