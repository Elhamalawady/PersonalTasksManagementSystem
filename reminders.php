
<?php
require_once "db.php";

$sql = "SELECT * FROM tasks
        WHERE deadline BETWEEN CURDATE()
        AND DATE_ADD(CURDATE(), INTERVAL 2 DAY)
        AND status = 'Pending'
        ORDER BY deadline ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Reminders</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Upcoming Task Reminders</h1>

    <p>Tasks that are due within the next two days.</p>

    <?php if ($result->num_rows > 0) { ?>

        <table>

            <tr>
                <th>Task Title</th>
                <th>Deadline</th>
                <th>Priority</th>
                <th>Status</th>
            </tr>

            <?php while ($task = $result->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($task["title"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($task["deadline"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($task["priority"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($task["status"]); ?>
                    </td>

                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <p>No upcoming tasks. You are all caught up!</p>

    <?php } ?>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>