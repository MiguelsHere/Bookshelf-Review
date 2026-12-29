<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <main class="content">
        <h1>O que é?</h1>
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Saepe fuga laboriosam nam quis voluptatibus ea debitis? Consectetur corrupti autem repellendus asperiores recusandae molestias, ratione eos reiciendis aliquam? Autem, voluptatem incidunt!</p><br>
        <div class="show">
            <?php if (empty($shelf)): ?>
                <h2>Ainda não há reviews.</h2>
                <?php else: ?>
                    <h2>Livros com as melhores reviews</h2>
                    <?php foreach ($shelf as $book): ?>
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
                <?php endif ?>
        </div>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>