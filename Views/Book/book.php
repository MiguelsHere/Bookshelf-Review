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
                <p><?= $book['book_description'] ?></p>
            <?php else: ?>
                <h1>Livro não encontrado!</h1>
            <?php endif ?>
    </main>
    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>