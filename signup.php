<?php
session_start();

$errors = $_SESSION["signup_errors"] ?? [];
$old = $_SESSION["signup_old"] ?? [];
unset($_SESSION["signup_errors"], $_SESSION["signup_old"]);
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekisteröidy | Pimeäverkko</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js" defer></script>
    <script src="js/validation.js" defer></script>
</head>
<body class="auth-page">
<main class="auth-card">
    <h1>Rekisteröidy</h1>

    <?php if (!empty($errors)): ?>
        <em><?= htmlspecialchars(implode(" ", $errors), ENT_QUOTES, "UTF-8") ?></em>
    <?php endif; ?>

    <div id="signup-server-error" role="alert" aria-live="polite"></div>

    <form action="process-signup.php" method="post" id="signup">
        <div>
            <label for="name">Nimi</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($old["name"] ?? "", ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div>
            <label for="email">Sähköposti</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old["email"] ?? "", ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div>
            <label for="password">Salasana</label>
            <input type="password" id="password" name="password">
        </div>

        <div>
            <label for="password_confirmation">Salasana uudelleen</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <button type="submit">Luo käyttäjä</button>
    </form>

    <div class="auth-links">
        <a href="login.php" class="secondary-action">Kirjaudu sisään</a>
    </div>
</main>
</body>
</html>
