<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Livros</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">

        <div class="show-options">
            <?php if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']): ?>
                <a href="index.php?action=book-insert">Adicionar Livros</a>
            <?php endif ?>
        </div><br>

        <div class="show">
            <?php if (empty($books)): ?>
                <h2>Ainda não há livros.</h2>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <div class="book">
                        <a href="index.php?action=book&id=<?= $book['book_id'] ?>">
                            <h4><?= htmlspecialchars($book['title']) ?></h4>
                        </a>
                        <h5><?= htmlspecialchars($book['author']) ?></h5>
                        <h5><?= htmlspecialchars($book['genre']) ?></h5>
                        <h6><?= htmlspecialchars($book['publisher']) ?></h6>
                        <h6><?= htmlspecialchars($book['ISBN']) ?></h6>
                    </div>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </main>
    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>