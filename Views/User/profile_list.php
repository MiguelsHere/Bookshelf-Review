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
        <div>
            <?php if (empty($profiles)): ?>
                <h2>Ainda não há perfis publicos.</h3>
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