<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Shelf</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <main class="content">
        <?php if (empty($shelf)): ?>
            <h2>Ainda não criaste reviews.</h2>
        <?php else: ?>
            <h2>As tuas reviews</h2>
            <div class="show">
                <?php foreach ($shelf as $book): ?>
                    <div class="book">
                        <a href="index.php?action=see-review&name=<?= $_SESSION['user_name'] ?>&id<?= $book['book_id'] ?>">
                            <h4><?= htmlspecialchars($book['title']) ?></h4>
                        </a>
                        <h5><?= htmlspecialchars($book['author']) ?></h5>
                        <h6><?= htmlspecialchars($book['publisher']) ?></h6>
                        <h6><?= htmlspecialchars($book['ISBN']) ?></h6>
                        <h5><?php if ($book['feedback'] == "LIKE") {
                                echo "Gostei";
                            } elseif ($book['feedback'] == "NEITHER") {
                                echo "Mais ou Menos";
                            } else {
                                echo "Não Gostei";
                            } ?></h5>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>