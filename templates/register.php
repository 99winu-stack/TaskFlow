<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – TaskFlow</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <main class="container">

        <h1>TaskFlow</h1>

        <p class="subtitle">Create your private local workspace</p>

        <section class="notebook auth-notebook">

            <h2>Create account</h2>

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
                        minlength="3"
                        maxlength="50"
                        autocomplete="username"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password (min. 8 characters)</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirm password</label>
                    <input
                        id="password_confirm"
                        type="password"
                        name="password_confirm"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <button type="submit" class="primary-button">Create account</button>
            </form>

            <p class="auth-switch">
                Already have an account? <a href="login.php">Sign in</a>
            </p>

        </section>

    </main>

</body>

</html>
