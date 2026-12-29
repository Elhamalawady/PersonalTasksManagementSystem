
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $task_id = $_POST["task_id"];

    $sql = "DELETE FROM tasks WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $task_id);

    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>