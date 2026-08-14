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

    <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $task = $_POST["task"];

            echo "<p>Task: $task</p>";
        }
    ?>

</body>
</html>