<!DOCTYPE html>
<html lang="pt">

<head>
    <?php require_once 'Views/Common/head.php' ?>
    <title>Bookshelf Review: Registar</title>
</head>

<body>
    <?php require_once 'Views/Common/nav.php' ?>

    <?php require_once 'Views/Common/alert.php' ?>

    <main class="content">
        <h1>Registar Conta</h1><br>
        <form action="index.php?action=register" method="post">

            <label for="username">Nome de Utilizador:</label>
            <input type="text" autocomplete="username" placeholder="ex. IloveFantasia" minlength="3" maxlength="50" id="user_name" name="user_name" required pattern="\S+"><br><br>

            <label for="email">Email:</label>
            <input type="email" autocomplete="email" placeholder="ex. exemplo@gmail.com" id="email" name="email" require pattern="\S+" d><br><br>

            <label for="password">Palavra-passe:</label>
            <input type="password" autocomplete="new-password" minlength="8" id=password name=password required><br><br>

            <label for="password">Confirmar Palavra-passe</label>
            <input type="password" minlength="8" id="confirm-password" name="confirm-password" required><br><br>

            <label>
                <input type="checkbox" id="agreement" name="agreement" required>
                <span>Li e aceito a <a href="index.php?action=privacy" target="_blank">política de privacidade</a>.</span>
            </label><br><br>

            <button type="submit">Registar</button>
    </main>

    </form>

    <?php require_once 'Views/Common/footer.php' ?>

    <script src="Views/User/password.js"></script>

</body>

</html>