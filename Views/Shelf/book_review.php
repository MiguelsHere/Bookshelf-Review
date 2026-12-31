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
            <form action="index.php?action=review-book&id=<?= $id ?>" method="post">
                <?php if ($shelf['review_title']): ?>
                    <input type="hidden" name="update" id="update" value="true">
                <?php endif ?>
                <label for="title">Titulo da Review:</label>
                <input type="text" value="<?= htmlspecialchars($shelf['review_title']) ?>" maxlength="100" minlength="1" id="review_title" name="review_title" required> <br><br>

                <label for="review">Review:</label><br>
                <textarea rows="7" id="review" name="review" maxlength="10000"><?= htmlspecialchars($shelf['review']) ?></textarea> <br><br>

                <p>Gostou do livro?</p>
                <label>
                    <input type="radio" name="feedback" value="LIKE" <?php if ($shelf['feedback'] == "LIKE") {echo "checked";} ?>> Gostei
                </label>

                <label>
                    <input type="radio" name="feedback" value="NEITHER" required<?php if ($shelf['feedback'] == "NEITHER") {echo "checked";} ?>> Mais ou Menos
                </label>

                <label>
                    <input type="radio" name="feedback" value="DISLIKE" <?php if ($shelf['feedback'] == "DISLIKE") {echo "checked";} ?>> Não Gostei
                </label><br><br>
                <label>
                    <input type="checkbox" id="favorite" name="favorite" <?php if ($shelf['favorite'] == 1) {echo "checked";} ?>>
                    <span>Favorito</span>
                </label><br><br>
                <?php if ($shelf['review_title']): ?>
                    <button type="submit">Atualizar Review</button>
                <?php else: ?>
                    <button type="submit">Criar Review</button>
                <?php endif ?>
            </form><br>
            <form action="index.php?action=review-book&id=<?= $id ?>" method="post">
                <input type="hidden" name="delete" id="delete" value="true">
                <button type="submit">Apagar</button>
            </form>
        <?php else: ?>
            <h1>Livro não encontrado!</h1>
        <?php endif ?>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>