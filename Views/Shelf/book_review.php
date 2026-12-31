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
            <h3><?= $shelf['genre'] ?></h3>
            <h4><?= $shelf['publisher'] ?></h4>
            <h5><?= $shelf['ISBN'] ?></h5><br>
            <form action="index.php?action=book-review&id=<?= $id ?>" method="post">
                <label for="title">Titulo da Review:</label>
                <input type="text" value="<?= $shelf['review_title'] ?>" maxlength="100" minlength="1" id="review_title" name="review_title" required> <br><br>

                <label for="description">Review:</label>
                <input type="text" value="<?= $shelf['review'] ?>" id="review" name="review" minlength="1" maxlength="10000"> <br><br>

                <fieldset>
                    <legend>Gostou do livro?</legend>
                    <label>
                        <input type="radio" name="feedback" value="LIKE"> Gostei
                    </label>

                    <label>
                        <input type="radio" name="feedback" value="NEITHER" required> Mais ou Menos
                    </label>

                    <label>
                        <input type="radio" name="feedback" value="DISLIKE"> Não Gostei
                    </label>
                </fieldset>
                <label>
                    <input type="checkbox" id="favorite" name="favorite" required>
                    <span>Favorito</span>
                </label><br>

                <button type="submit">Criar/Atualizar Review</button>
            </form><br>
            <form action="index.php?action=book-review&id=<?= $id ?>" method="post">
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