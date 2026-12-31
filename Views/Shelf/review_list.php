<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Reviews</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">
        <div class="show-options">
            <form action="index.php?action=review-list&id=<?= $id ?>" method="post" class="form-options">
                <label>
                    <input type="radio" name="feedback" value="LIKE" > Gostei
                </label>

                <label>
                    <input type="radio" name="feedback" value="NEITHER" required> Neutro
                </label>

                <label>
                    <input type="radio" name="feedback" value="DISLIKE"> Não Gostei
                </label><br><br>
                <button type="submit">Filtrar</button>

                <a href="index.php?action=review-book&id=<?= $id ?>">Criar/Editar Review</a>

            </form>
        </div><br><br>


        <div class="show">
            <?php if (empty($shelf)): ?>
                <h2>Ainda não há reviews deste livro.</h2>
            <?php else: ?>
                <?php foreach ($shelf as $review): ?>
                    <div class="book">
                        <h4><a href="index.php?action=see-review&shelf=<?= $review['shelf_id'] ?>"><?= htmlspecialchars($review['review_title']) ?></a></h4>
                        <h5><?php if ($review['feedback'] == "LIKE") {
                                echo "Gostei";
                            } elseif ($review['feedback'] == "NEITHER") {
                                echo "Mais ou Menos";
                            } else {
                                echo "Não Gostei";
                            } ?></h5>
                        <p>por <a href="index.php?action=profile&user_name=<?= htmlspecialchars($review['user_name']) ?>"><?= htmlspecialchars($review['user_name']) ?></p>
                    </div>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </main>
    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>