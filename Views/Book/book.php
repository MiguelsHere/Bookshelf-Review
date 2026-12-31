<?php
$genres = [
    'Terror',
    'Ação',
    'Aventura',
    'Fantasia',
    'Ficção Científica',
    'Mistério',
    'Thriller',
    'Policial',
    'Romântico',
    'Drama',
    'Comédia',
    'Sátira',
    'Ficção Histórica',
    'Guerra',
    'Western',
    'Distopia',
    'Jovem Adulto',
    'Infantil',
    'Poesia',
    'Biografia',
    'Autobiografia',
    'Memórias',
    'Não Ficção',
    'Autoajuda',
    'Filosofia',
    'Psicologia',
    'Religião',
    'Mitologia',
    'Conto de Fadas',
    'Folclore',
    'Realismo Mágico',
    'Fantasia Urbana',
    'Paranormal',
    'Steampunk',
    'Cyberpunk',
    'Ópera Espacial',
    'Novela Gráfica',
    'Romance de Formação',
    'Família',
    'Jurídico',
    'Médico',
    'Político',
    'Espionagem',
    'Desporto',
    'Viagens',
    'Culinária',
    'Arte',
    'Música',
    'Ciência',
    'Tecnologia',
    'Negócios',
    'Educação',
    'Referência',
    'Épico',
    'Tragédia'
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
            <a href="index.php?action=review-list&id=<?= $book['book_id'] ?>">Ver reviews</a><br><br>
            <?php if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']): ?>
                <form action="index.php?action=book&id=<?= $book['book_id'] ?>" method="post">
                    <label for="title">Titulo:</label>
                    <input type="text" value="<?= $book['title'] ?>" maxlength="100" minlength="1" id="title" name="title" required> <br><br>

                    <label for="author">Autor:</label>
                    <input type="text" value="<?= $book['author'] ?>" maxlength="100" minlength="1" id="author" name="author"> <br><br>

                    <fieldset class="genres">
                        <legend>Generos</legend>
                        <?php foreach ($genres as $genre): ?>
                            <label><input type="checkbox" name="genre[]" value="<?= $genre ?>"<?php if (in_array($genre, explode(',', $book['genre']))){ echo "Checked";} ?>> <?= $genre ?></label>
                        <?php endforeach ?>
                    </fieldset><br>

                    <label for="publisher">Editora:</label>
                    <input type="text" value="<?= $book['publisher'] ?>" maxlength="100" minlength="1" id="publisher" name="publisher" required> <br><br>

                    <label for="ISBN">ISBN:</label>
                    <input type="text" value="<?= $book['ISBN'] ?>" id="ISBN" name="ISBN" minlength="13" maxlength="13" required> <br><br>

                    <label for="description">Descrição:</label><br>
                    <textarea rows="8" value="" id="description" name="description" minlength="1" maxlength="10000"><?= $book['book_description'] ?> </textarea><br><br>
 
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