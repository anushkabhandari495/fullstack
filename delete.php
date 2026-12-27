<?php

require 'auth_check.php';
require_once "connect.php";

$message = "";

$course = null;

// GET COURSE ID

$id = $_GET["id"] ?? $_POST["CourseID"] ?? "";

if (!ctype_digit((string)$id) || (int)$id < 1) {

    die("Invalid course ID.");

}

// GET COURSE DETAILS

$stmt = $pdo->prepare(
    "SELECT * FROM Courses WHERE CourseID = ?"
);

$stmt->execute([(int)$id]);

$course = $stmt->fetch();

if (!$course) {

    die("Course not found.");

}

// DELETE COURSE AFTER CONFIRMATION

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $stmt = $pdo->prepare(
        "DELETE FROM Courses WHERE CourseID = ?"
    );

    $stmt->execute([(int)$id]);

    header("Location: index.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Course - LearnSpace</title>
</head>

<body>

    <h1>Delete Course</h1>
    <a href="logout.php">Logout</a>

    <p>Are you sure you want to delete this course?</p>

    <h2>
        <?php echo htmlspecialchars($course["CourseTitle"]); ?>
    </h2>

    <p>
        <?php echo htmlspecialchars($course["Description"]); ?>
    </p>

    <form method="POST">

        <input
            type="hidden"
            name="CourseID"
            value="<?php echo (int)$course["CourseID"]; ?>"
        >

        <button type="submit">Yes, Delete Course</button>

    </form>

    <br>

    <a href="index.php">Cancel and Go Back</a>

</body>

</html>
```