<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <?php if (!empty($book)): ?>
        <title>Bookshelf Review: <?= $book['title'] ?></title>
    <?php else: ?>
        <title>Bookshelf Review: Livro não encontrado</title>
    <?php endif ?>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <main class="content">
        <?php if (!empty($book)): ?>
            <h1><?= $book['title'] ?></h1>
            <h2><?= $book['author'] ?></h2>
            <h3><?= $book['genre'] ?></h3>
            <h4><?= $book['ISBN'] ?></h3><br>
                <p><?= $book['book_description'] ?></p><br>
                <?php if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']): ?>
                    <form action="index.php?action=book&id=<?= $book['book_id'] ?>" method="post">
                        <label for="title">Titulo:</label>
                        <input type="text" value="<?= $book['title'] ?>" max="100" min="1" id="title" nome="title" required> <br>

                        <label for="ISBN">ISBN:</label>
                        <input type="number" value="<?= $book['ISBN'] ?>" id="ISBN" nome="ISBN" required> <br>

                        <label for="title">Editora:</label>
                        <input type="text" value="<?= $book['publisher'] ?>" max="100" min="1" id="publisher" nome="publisher" required> <br>

                        <label for="author">Titulo:</label>
                        <input type="text" value="<?= $book['author'] ?>" max="100" min="1" id="title" nome="title"> <br><br>

                        <button type="submit">Atualizar</button>
                    </form><br>
                    <form action="index.php?action=book&id=<?= $book['book_id'] ?>" method="post">
                        <input type="hidden" name="delete" id="delete" value="true">
                        <button type="submit">Apagar</button>
                    </form>
                <?php endif ?>
            <?php else: ?>
                <h1>Livro não encontrado!</h1>
            <?php endif ?>

    </main>
    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>