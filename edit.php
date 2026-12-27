<?php

require 'auth_check.php';
require_once "connect.php";

$message = "";

// GET ALL COURSES

$courses = $pdo->query(
    "SELECT CourseID, CourseTitle FROM Courses"
)->fetchAll();

// GET COURSE LEVELS

$levels = $pdo->query(
    "SELECT LevelID, LevelName FROM CourseLevels"
)->fetchAll();

// UPDATE COURSE

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["CourseID"] ?? "";
    $title = trim($_POST["CourseTitle"] ?? "");
    $description = trim($_POST["Description"] ?? "");
    $duration = $_POST["DurationWeeks"] ?? "";
    $levelID = $_POST["LevelID"] ?? "";

    if (
        !ctype_digit((string)$id) ||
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

            $sql = "UPDATE Courses
                    SET CourseTitle = ?,
                        Description = ?,
                        DurationWeeks = ?,
                        LevelID = ?
                    WHERE CourseID = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $description,
                (int)$duration,
                (int)$levelID,
                (int)$id
            ]);

            header("Location: index.php");
            exit;
        }
    }
}

// GET SELECTED COURSE

$selectedCourse = null;

if (isset($_GET["id"]) && ctype_digit($_GET["id"])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM Courses WHERE CourseID = ?"
    );

    $stmt->execute([(int)$_GET["id"]]);

    $selectedCourse = $stmt->fetch();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Course - LearnSpace</title>
</head>

<body>

    <h1>Edit a Course</h1>
    <a href="logout.php">Logout</a>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="GET">

        <label>Select a Course:</label><br>

        <select name="id" required>

            <option value="">Choose a course</option>

            <?php foreach ($courses as $course): ?>

                <option value="<?php echo $course["CourseID"]; ?>"
                    <?php
                    if (
                        isset($_GET["id"]) &&
                        $_GET["id"] == $course["CourseID"]
                    ) {
                        echo "selected";
                    }
                    ?>>
                    <?php echo htmlspecialchars($course["CourseTitle"]); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Select Course</button>

    </form>

    <?php if ($selectedCourse): ?>

        <h2>Update Course Details</h2>

        <form method="POST">

            <input type="hidden" name="CourseID"
                value="<?php echo $selectedCourse["CourseID"]; ?>">

            <label>Course Title:</label><br>

            <input type="text" name="CourseTitle"
                value="<?php echo htmlspecialchars($selectedCourse["CourseTitle"]); ?>"
                required>

            <br><br>

            <label>Description:</label><br>

            <textarea name="Description" required><?php
                echo htmlspecialchars($selectedCourse["Description"]);
            ?></textarea>

            <br><br>

            <label>Duration (Weeks):</label><br>

            <input type="number" name="DurationWeeks"
                value="<?php echo $selectedCourse["DurationWeeks"]; ?>"
                min="1" required>

            <br><br>

            <label>Course Level:</label><br>

            <select name="LevelID" required>

                <?php foreach ($levels as $level): ?>

                    <option value="<?php echo $level["LevelID"]; ?>"
                        <?php
                        if ($level["LevelID"] == $selectedCourse["LevelID"]) {
                            echo "selected";
                        }
                        ?>>
                        <?php echo htmlspecialchars($level["LevelName"]); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <button type="submit">Update Course</button>

        </form>

    <?php endif; ?>

    <br>

    <a href="index.php">Back to LearnSpace</a>

</body>

</html>
