<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <main class="content">
        <h1>O que é a Bookshelf Review?</h1><br>
        <p>A Bookshelf Review permite ao Utilizador fazer review de livros que leu dar-lhes feedback e encontrar outros livros que lhe interessem usando o feedback de outros utilizadores, desta forma simplifica a procura de livros que lhe interessam e mantém em mente os que já leu.</p><br>

        <?php if (empty($books)): ?>
            <h2>Ainda não há reviews.</h2>
        <?php else: ?>
            <h2>Livros com as melhores reviews</h2><br>
            <div class="show">
                <?php foreach ($books as $book): ?>
                    <div class="book">
                        <a href="index.php?action=book&id=<?= $book['book_id'] ?>">
                            <h3><?= htmlspecialchars($book['title']) ?></h4>
                        </a>
                        <h4><?= htmlspecialchars($book['author']) ?></h4>
                        <h4><?= htmlspecialchars($book['genre']) ?></h4>
                        <h5><?= htmlspecialchars($book['publisher']) ?></h5>
                        <h6><?= htmlspecialchars($book['ISBN']) ?></h6>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>