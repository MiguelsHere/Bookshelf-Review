<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Perfil</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="profile">
        <?php if (!empty($info)): ?>
            <?php if (isset($_SESSION['user_name']) && $info['user_name'] == $_SESSION['user_name']): ?>
                <form action="index.php?action=profile" method="post">

                    <h3>Dados do Perfil</h3><br>
                    <label for="username">Nome de Utilizador:</label>
                    <input type="text" autocomplete="username" placeholder="ex. IloveFantasia" minlength="3" maxlength="50" id="username" name="username" value="<?= htmlspecialchars($info['user_name']) ?>" required pattern="\S+"><br><br>

                    <label for="user_description">Descrição:</label><br>
                    <textarea rows="7" id="user_description" name="user_description" maxlength="10000"><?= htmlspecialchars($info['user_description']) ?></textarea><br><br>

                    <label for="birth">Data de nascimento:</label>
                    <input type="date" autocomplete="bday" id="birth" name="birth" value="<?= $info['birth_date'] ?>"><br><br>

                    <label for="public">
                        <span>Perfil Publico</span>
                        <input type="checkbox" id="public" name="public"
                            <?php if ($info['is_public']):
                                echo "checked=true"  ?>
                            <?php endif ?>>

                    </label><br><br>

                    <div>
                        <h3>Dados da conta</h4><br>
                            <p>Para alterar o email e a palavra-passe insirar a palavra-passe atual e os dados que quer mudar.</p><br>
                            <label for="password">Palavra-passe:</label>
                            <input type="password" autocomplete="current-password" minlength="8" id="password" name="password"><br><br>

                            <label for="email">Novo Email:</label>
                            <input type="email" autocomplete="email" placeholder="ex. exemplo@gmail.com" id="email" name="email" pattern="\S+"><br>

                            <label for="new_password">Nova Palavra-passe:</label>
                            <input type="password" autocomplete="new-password" minlength="8" id="new_password" name="new_password"><br><br>

                            <button type="submit">Atualizar </button>
                    </div>
                </form><br>

                <?php if (!$info['can_review']): ?>
                    <p>Está conta não pode criar mais reviews!</p>
                <?php endif ?>

                <p>Criada em <?= $info['created_in'] ?></p>

            <?php else: ?>
                <h2> <?= htmlspecialchars($info['user_name']) ?></h2>
                <?php if ($info['is_mod']): ?>
                    <span>MODERADOR</span>
                <?php endif ?>
                <h4>Descrição:</h4>
                <p><?= htmlspecialchars($info['user_description']) ?></p>

                <h4>Data de nascimento:</h4>
                <p> <?= $info['birth_date'] ?> </p> <br>
                <p>Pode criar reviews: <?= $info['can_review'] ? "Sim " : "Não"; ?></p>
                <form action="index.php?action=profile&user_name=<?= $info['user_name'] ?>" method="post">
                    <input type="hidden" id="user_name" name="user_name" value="<?= $info['user_name'] ?>">
                    <input type="hidden" id="can_review" name="can_review" value="<?= $info['can_review'] ?>">
                    <button type="submit">Alterar privilégios</button>
                </form> <br>
                <p>Criada em <?= $info['created_in'] ?></p>
                <?php if (isset($_SESSION['is_mod']) && $_SESSION['is_mod']): ?>

                <?php endif ?>
            <?php endif ?>
        <?php else: ?>
            <h2>Este perfil não existe ou está privado.</h2>
        <?php endif ?>
    </main>

    <?php require_once 'Views/Common/footer.php' ?>
</body>

</html>