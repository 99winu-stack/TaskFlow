<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – TaskFlow</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <main class="container">

        <h1>TaskFlow</h1>

        <p class="subtitle">Sign in to open your notebooks</p>

        <section class="notebook auth-notebook">

            <h2>Login</h2>

            <?php if ($error !== null): ?>
                <p class="error-banner" role="alert"><?= e($error) ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <?= csrfField() ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="<?= e($username) ?>"
                        autocomplete="username"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required>
                </div>

                <button type="submit" class="primary-button">Sign in</button>
            </form>

            <p class="auth-switch">
                No account yet? <a href="register.php">Create a local account</a>
            </p>

        </section>

    </main>

</body>

</html>
