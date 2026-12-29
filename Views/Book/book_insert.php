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
    <title>Bookshelf Review: Inserir Livro</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">
        <form action="index.php?action=book-insert" method="post">
            <label for="title">Titulo:</label>
            <input type="text" maxlength="100" minlength="1" id="title" name="title" required> <br><br>

            <label for="author">Autor:</label>
            <input type="text" maxlength="100" minlength="1" id="author" name="author"> <br><br>

            <fieldset class="genres">
                <legend>Generos</legend>
                <?php foreach ($genres as $genre): ?>
                    <label><input type="checkbox" name="genre[]" value="<?= $genre ?>"> <?= $genre ?></label>
                <?php endforeach ?>
            </fieldset><br>

            <label for="publisher">Editora:</label>
            <input type="text" maxlength="100" minlength="1" id="publisher" name="publisher" required> <br><br>

            <label for="ISBN">ISBN:</label>
            <input type="text" id="ISBN" name="ISBN" minlength="13" maxlength="13" required> <br><br>

            <label for="book_description">Descrição:</label>
            <input type="text" id="book_description" name="book_description" minlength="1" maxlength="10000"> <br><br>

            <button type="submit">Inserir Livro</button>
        </form>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>