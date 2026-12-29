
<?php
require_once "db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

$sql = "SELECT * FROM tasks
        WHERE title LIKE ?
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$searchTerm = "%" . $search . "%";

$stmt->bind_param("s", $searchTerm);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Personal Tasks Management System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Personal Tasks Management System</h1>

    <p>Organize your daily tasks easily.</p>

    <p>
        <a href="reminders.php">View Task Reminders</a>
    </p>

    <h2>Add New Task</h2>

    <form action="add_task.php" method="POST">

        <label>Task Title:</label>
        <input type="text" name="title" required>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <label>Deadline:</label>
        <input type="date" name="deadline">

        <label>Priority:</label>

        <select name="priority" required>
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>

        <button type="submit">Add Task</button>

    </form>

    <h2>My Tasks</h2>

    <form action="index.php" method="GET">

        <label>Search Tasks:</label>

        <input type="text"
               name="search"
               placeholder="Enter task title..."
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit">Search</button>

        <a href="index.php">Show All Tasks</a>

    </form>

    <table>

        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Deadline</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($task = $result->fetch_assoc()) { ?>

        <tr>

            <td>
                <?php echo htmlspecialchars($task["title"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($task["description"] ?? ""); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($task["deadline"] ?? ""); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($task["priority"] ?? ""); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($task["status"]); ?>
            </td>

            <td>

                <?php if ($task["status"] != "Completed") { ?>

                    <form action="update_task.php" method="POST">

                        <input type="hidden"
                               name="task_id"
                               value="<?php echo $task["id"]; ?>">

                        <button type="submit">
                            Mark as Completed
                        </button>

                    </form>

                <?php } ?>

                <form action="delete_task.php" method="POST">

                    <input type="hidden"
                           name="task_id"
                           value="<?php echo $task["id"]; ?>">

                    <button type="submit">Delete</button>

                </form>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>