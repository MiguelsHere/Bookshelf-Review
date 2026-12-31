<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Utilizadores</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">
        <div class="show-options">
            <form action="index.php?action=profile-list" method="post" class="form-options">
                <label for="filter">Procurar:</label>
                <input type="text" name="filter" id="filter" maxlength="50">
                <button type="submit">Filtar</button>
            </form>
        </div><br>
        <div>
            <?php if (empty($profiles)): ?>
                <h2>Perfis não encontrados.</h3>
                <?php else: ?>
                    <table class="profiles">
                        <tr>
                            <th>Nome</th>
                            <th>Criado em</th>
                        </tr>
                        <?php foreach ($profiles as $profile): ?>
                            <tr>
                                <td><a href="index.php?action=profile&user_name=<?= htmlspecialchars($profile['user_name']) ?>"><?= htmlspecialchars($profile['user_name']) ?></a></td>
                                <td><?= $profile['created_in'] ?></td>
                            </tr>
                        <?php endforeach ?>
                    </table>

                <?php endif ?>
        </div>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>