<?php

require "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // EDIT
    if (isset($_POST["edit_id"], $_POST["task"])) {

        $task = trim($_POST["task"]);
        $id = $_POST["edit_id"];

        if ($task !== "") {

            $stmt = $pdo->prepare(
                "UPDATE tasks SET task = ? WHERE id = ?"
            );

            $stmt->execute([$task, $id]);
        }

        header("Location: index.php");
        exit;
    }

    // DELETE
    if (isset($_POST["delete_id"])) {

        $id = $_POST["delete_id"];

        $stmt = $pdo->prepare(
            "DELETE FROM tasks WHERE id = ?"
        );

        $stmt->execute([$id]);

        header("Location: index.php");
        exit;
    }

    // CREATE
    if (isset($_POST["task"])) {

        $task = trim($_POST["task"]);

        if ($task !== "") {

            $stmt = $pdo->prepare(
                "INSERT INTO tasks (task, done) VALUES (?, ?)"
            );

            $stmt->execute([$task, 0]);

            header("Location: index.php");
            exit;
        }
    }
}

$stmt = $pdo->query("SELECT * FROM tasks");

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// MESSAGE
if (count($tasks) <= 3) {

    $messages = [
        "Need more flows.",
        "Your notebook looks a little empty..."
    ];
} else {

    $messages = [
        "Looking good.",
        "Getting things done.",
        "Keep flowing, but don't overflow"
    ];
}

$message = $messages[array_rand($messages)];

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
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <main class="container">

        <h1>TaskFlow</h1>

        <p class="subtitle">Manage your tasks</p>

        <form method="POST" class="task-form">
            <input
                type="text"
                name="task"
                placeholder="Enter a task"
                required>
            <button type="submit">Add task</button>
        </form>

        <section class="notebook">

            <h2>My flows</h2>

            <?php foreach ($tasks as $task): ?>

                <div class="flows">

                    <input
                        type="checkbox"
                        name="done"
                        value="1"
                        <?= $task["done"] ? "checked" : "" ?>>

                    <span class="task-text">
                        <?= $task["task"] ?>
                    </span>

                    <form method="POST" class="edit-form">

                        <input
                            type="hidden"
                            name="edit_id"
                            value="<?= $task["id"] ?>">

                        <button
                            type="button"
                            class="edit-button"
                            onclick="editTask(this)">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </form>

                    <form method="POST">
                        <input
                            type="hidden"
                            name="delete_id"
                            value="<?= $task["id"] ?>">

                        <button
                            type="submit"
                            class="delete-button">
                            <i class="fa fa-trash-o"></i>
                        </button>
                    </form>

                </div>
            <?php endforeach; ?>

            <p class="flow-message">
                <?= $message ?>
            </p>

        </section>

    </main>

    <script src="script.js"></script>

</body>

</html>