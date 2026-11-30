<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <?php if (isset($book)): ?>
        <title>Bookshelf Review: <?= $book['title'] ?></title>
    <?php else: ?>
        <title>Bookshelf Review: Livro Não Encontrado</title>
    <?php endif ?>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <main class="content">
        <h1><?= $book['title'] ?></h1>
        <h2><?= $book['author'] ?></h2>
        <h4><?= $book['ISBN'] ?></h3><br>

            <p><?= $book['book_description'] ?></p>
    </main>
    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>