<?php
$genres = [
    'Horror',
    'Action',
    'Adventure',
    'Fantasy',
    'Science Fiction',
    'Mystery',
    'Thriller',
    'Crime',
    'Romance',
    'Drama',
    'Comedy',
    'Satire',
    'Historical Fiction',
    'War',
    'Western',
    'Dystopian',
    'Young Adult',
    'Children',
    'Poetry',
    'Biography',
    'Autobiography',
    'Memoir',
    'Non-Fiction',
    'Self-Help',
    'Philosophy',
    'Psychology',
    'Religion',
    'Mythology',
    'Fairy Tale',
    'Folklore',
    'Magical Realism',
    'Urban Fantasy',
    'Paranormal',
    'Steampunk',
    'Cyberpunk',
    'Space Opera',
    'Graphic Novel',
    'Coming of Age',
    'Family',
    'Legal',
    'Medical',
    'Political',
    'Espionage',
    'Sports',
    'Travel',
    'Cooking',
    'Art',
    'Music',
    'Science',
    'Technology',
    'Business',
    'Education',
    'Reference',
    'Epic',
    'Tragedy'
];
?>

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

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">
        <?php if (!empty($book)): ?>
            <h1><?= $book['title'] ?></h1>
            <h2><?= $book['author'] ?></h2>
            <h3><?= $book['genre'] ?></h3>
            <h4><?= $book['publisher'] ?></h4>
            <h5><?= $book['ISBN'] ?></h5><br>
            <p><?= $book['book_description'] ?></p><br>
            <?php if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']): ?>
                <form action="index.php?action=book&id=<?= $book['book_id'] ?>" method="post">
                    <label for="title">Titulo:</label>
                    <input type="text" value="<?= $book['title'] ?>" maxlength="100" minlength="1" id="title" name="title" required> <br><br>

                    <label for="author">Autor:</label>
                    <input type="text" value="<?= $book['author'] ?>" maxlength="100" minlength="1" id="author" name="author"> <br><br>

                    <fieldset class="genres">
                        <legend>Generos</legend>
                        <?php foreach ($genres as $genre): ?>
                            <label><input type="checkbox" name="genre[]" value="<?= $genre ?>"> <?= $genre ?></label>
                        <?php endforeach ?>
                    </fieldset><br>

                    <label for="publisher">Editora:</label>
                    <input type="text" value="<?= $book['publisher'] ?>" maxlength="100" minlength="1" id="publisher" nome="publisher" required> <br><br>

                    <label for="ISBN">ISBN:</label>
                    <input type="number" value="<?= $book['ISBN'] ?>" id="ISBN" name="ISBN" minlength="13" maxlength="13" required> <br><br>

                    <label for="book_description">Descrição:</label>
                    <input type="text" value="<?= $book['book_descriptionSBN'] ?>" id="book_description" name="book_description" minlength="1" maxlength="10000"> <br><br>

                    <button type="submit">Atualizar</button>
                </form><br>
                <form action="index.php?action=book&id=<?= $book['book_id'] ?>" method="post">
                    <input type="hidden" name="delete" id="delete" value="true">
                    <button type="submit">Apagar</button>
                </form>
            <?php endif ?>
        <?php else: ?>
            <h1>Livro não encontrado!</h1>
        <?php endif ?>

    </main>
    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>