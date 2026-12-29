
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $deadline = $_POST["deadline"];
    $priority = $_POST["priority"];

    if (!empty($title)) {

        $sql = "INSERT INTO tasks (title, description, deadline, priority)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $title, $description, $deadline, $priority);

        $stmt->execute();

        header("Location: index.php");
        exit();

    } else {
        echo "Task title is required.";
    }
}
?>