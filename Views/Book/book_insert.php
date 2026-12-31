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
            <input type="text" id="ISBN" name="ISBN" minlength="13" maxlength="13" required pattern="[0-9]+"> <br><br>

            <label for="description">Descrição:</label><br>
            <textarea rows="8" id="description" name="description" minlength="1" maxlength="10000"><?= $book['book_description'] ?> </textarea><br><br>

            <button type="submit">Inserir Livro</button>
        </form>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>
