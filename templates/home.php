<?php
/**
 * View-Template für die Startseite (reine Darstellung, keine SQL-Abfragen).
 *
 * Fachbegriff: Separation of Concerns – HTML und Datenbank-Logik bleiben getrennt.
 * Alle Ausgaben laufen über `e(...)` (XSS-Schutz) und alle Formulare tragen `csrfField()`.
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow</title>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <main class="container">

        <header class="top-bar">
            <div>
                <h1>TaskFlow</h1>
                <p class="subtitle">Manage your tasks</p>
            </div>

            <div class="user-controls">
                <span class="user-badge">Signed in as <strong><?= e($username) ?></strong></span>
                <form action="logout.php" method="POST" class="logout-form">
                    <?= csrfField() ?>
                    <button type="submit" class="logout-button">Log out</button>
                </form>
            </div>
        </header>

        <form method="POST" class="task-form">
            <?= csrfField() ?>
            <input
                type="text"
                name="task"
                placeholder="Enter a task"
                maxlength="200"
                required>
            <button type="submit">Add task</button>
        </form>

        <section class="notebook">

            <h2><?= e($context['project_title']) ?></h2>

            <?php foreach ($tasks as $task): ?>
                <?php $isDone = (bool) $task['is_done']; ?>

                <div class="flows">

                    <form method="POST" class="toggle-form">
                        <?= csrfField() ?>
                        <input
                            type="hidden"
                            name="toggle_id"
                            value="<?= e((string) $task['id']) ?>">
                        <input
                            type="checkbox"
                            aria-label="Mark task as done"
                            onchange="this.form.submit()"
                            <?= $isDone ? 'checked' : '' ?>>
                    </form>

                    <span class="task-text <?= $isDone ? 'is-done' : '' ?>">
                        <?= e($task['title']) ?>
                    </span>

                    <form method="POST" class="edit-form">
                        <?= csrfField() ?>
                        <input
                            type="hidden"
                            name="edit_id"
                            value="<?= e((string) $task['id']) ?>">

                        <button
                            type="button"
                            class="edit-button"
                            aria-label="Edit task"
                            onclick="editTask(this)">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </form>

                    <form method="POST">
                        <?= csrfField() ?>
                        <input
                            type="hidden"
                            name="delete_id"
                            value="<?= e((string) $task['id']) ?>">

                        <button
                            type="submit"
                            class="delete-button"
                            aria-label="Delete task">
                            <i class="fa fa-trash-o"></i>
                        </button>
                    </form>

                </div>
            <?php endforeach; ?>

            <p class="flow-message">
                <?= e($message) ?>
            </p>

        </section>

    </main>

    <script src="assets/script.js"></script>

</body>

</html>
