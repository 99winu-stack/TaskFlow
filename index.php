<?php

require "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $task = $_POST["task"];

    $stmt = $pdo->prepare(
        "INSERT INTO tasks (task, done) VALUES (?, ?)"
    );

    $stmt->execute([$task, 0]);
    
    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM tasks");

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow</title>
</head>

<body>

    <h1>TaskFlow</h1>

    <p>My task management application.</p>

    <form method="POST">
        <input type="text" name="task" placeholder="Enter a task">
        <button type="submit">Add Task</button>
    </form>

    <h2>Tasks</h2>

<?php foreach ($tasks as $task): ?>

    <p>
        <?= $task["task"] ?>
    </p>

<?php endforeach; ?>

</body>
</html>