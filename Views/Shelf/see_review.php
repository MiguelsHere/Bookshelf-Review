<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Review</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">
        <?php if (!empty($shelf)): ?>
            <h1><?= $shelf['title'] ?></h1>
            <h2><?= $shelf['author'] ?></h2>
            <h4><?= $shelf['publisher'] ?></h4>
            <h5><?= $shelf['ISBN'] ?></h5><br>

            <h2><?= htmlspecialchars($shelf['review_title']) ?></h2><br>

            <p><?= htmlspecialchars($shelf['review']) ?></p><br>

            <p>por <a href="index.php?action=profile&user_name=<?= htmlspecialchars($shelf['user_name']) ?>"><?= htmlspecialchars($shelf['user_name']) ?></p><br>
            <?php if ($shelf['user_name'] == $_SESSION['user_name']): ?>
                <a href="index.php?action=review-book&id=<?= $shelf['book_id'] ?>">Edit</a><br><br>
            <?php endif ?>
            <?php if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']): ?>
                <form action="index.php?action=delete-review&shelf=<?= $shelf['shelf_id'] ?>" method="post">
                    <input type="hidden" name="delete" id="delete" value="true">
                    <button type="submit">Apagar</button>
                </form>
            <?php endif ?>
        <?php else: ?>
            <h1>Review não encontrada!</h1>
        <?php endif ?>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>