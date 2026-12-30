<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Shelf</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <main class="content">
        <div class="show">
            <?php if (empty($shelf)): ?>
                <h2>Ainda não há reviews.</h2>
            <?php else: ?>
                <h2>As tuas reviews</h2>
                <?php foreach ($shelf as $book): ?>
                    <div class="book">
                        <a href="index.php?action=book&id=<?= $book['book_id'] ?>">
                            <h4><?= htmlspecialchars($book['title']) ?></h4>
                        </a>
                        <h5><?= htmlspecialchars($book['author']) ?></h5>
                        <h5><?= htmlspecialchars($book['genre']) ?></h5>
                        <h6><?= htmlspecialchars($book['publisher']) ?></h6>
                        <h6><?= htmlspecialchars($book['ISBN']) ?></h6>
                        <h5><?= $book['feedback'] ?></h5>
                    </div>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>