<?php

require 'auth_check.php';
require_once "connect.php";

$message = "";

$levels = $pdo->query(
    "SELECT LevelID, LevelName FROM CourseLevels"
)->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["CourseTitle"] ?? "");
    $description = trim($_POST["Description"] ?? "");
    $duration = $_POST["DurationWeeks"] ?? "";
    $levelID = $_POST["LevelID"] ?? "";

    if (
        $title === "" ||
        $description === "" ||
        !ctype_digit((string)$duration) ||
        (int)$duration < 1 ||
        !ctype_digit((string)$levelID)
    ) {
        $message = "Please enter valid course details.";
    } else {

        $checkLevel = $pdo->prepare(
            "SELECT LevelID FROM CourseLevels WHERE LevelID = ?"
        );
        $checkLevel->execute([(int)$levelID]);

        if (!$checkLevel->fetch()) {
            $message = "Please select a valid course level.";
        } else {

            $sql = "INSERT INTO Courses
                    (CourseTitle, Description, DurationWeeks, LevelID)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $description,
                (int)$duration,
                (int)$levelID
            ]);

            header("Location: index.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Course - LearnSpace</title>
</head>

<body>

    <h1>Add a New Course</h1>
    <a href="logout.php">Logout</a>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Course Title:</label><br>
        <input type="text" name="CourseTitle" required>
        <br><br>

        <label>Description:</label><br>
        <textarea name="Description" required></textarea>
        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="DurationWeeks" min="1" required>
        <br><br>

        <label>Course Level:</label><br>
        <select name="LevelID" required>

            <option value="">Select Level</option>

            <?php foreach ($levels as $level): ?>
                <option value="<?php echo $level["LevelID"]; ?>">
                    <?php echo htmlspecialchars($level["LevelName"]); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Add Course</button>

    </form>

    <br>

    <a href="index.php">Back to LearnSpace</a>

</body>
</html>
